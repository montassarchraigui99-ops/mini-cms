<?php

namespace App\Services;

use App\Models\Review;
use App\Models\Service;
use App\Models\ServiceCategory;
use App\Models\SupplierProfile;
use App\Models\User;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Support\Str;

/**
 * Réponses déterministes : aucune génération libre, aucun appel réseau externe.
 * Les seules données dynamiques proviennent de la base ServiceHub et des routes nommées.
 */
class ChatbotService
{
    /**
     * @var array<int, array{patterns: array<int, string>, handler: string}>
     */
    private const INTENTS = [
        ['patterns' => ['/\b(bonjour|salut|hello|aide|aidez|que peux tu faire)\b/'], 'handler' => 'welcome'],
        ['patterns' => ['/\b(combien|nombre)\b.*\bservices?\b/', '/\bservices?\b.*\b(combien|nombre)\b/'], 'handler' => 'serviceCount'],
        ['patterns' => ['/\b(combien|nombre)\b.*\bfournisseurs?\b/', '/\bfournisseurs?\b.*\b(combien|nombre)\b/'], 'handler' => 'supplierCount'],
        ['patterns' => ['/\b(combien|nombre)\b.*\bavis\b/', '/\bavis\b.*\b(combien|nombre)\b/'], 'handler' => 'reviewCount'],
        ['patterns' => ['/\b(devenir|etre|inscrire)\b.*\bfournisseur\b/', '/\bdevenir fournisseur\b/'], 'handler' => 'becomeSupplier'],
        ['patterns' => ['/\b(demande|demander|creer|faire|obtenir)\b.*\bdevis\b/', '/\bdevis\b.*\b(demande|demander|obtenir)\b/'], 'handler' => 'requestQuote'],
        ['patterns' => ['/\bcomparer\b.*\bdevis\b/', '/\bdevis\b.*\bcomparer\b/'], 'handler' => 'compareQuotes'],
        ['patterns' => ['/\bmes demandes\b/', '/\bsuivre\b.*\bdemande\b/'], 'handler' => 'myRequests'],
        ['patterns' => ['/\bmessagerie\b/', '/\bmessages?\b/', '/\b(ecrire|discuter|contacter)\b.*\bfournisseur\b/'], 'handler' => 'messaging'],
        ['patterns' => ['/\bavis\b/', '/\bnoter\b/', '/\bevaluer\b/'], 'handler' => 'review'],
        ['patterns' => ['/\bfavoris?\b/'], 'handler' => 'favorites'],
        ['patterns' => ['/\breclamation\b/', '/\breclamer\b/', '/\bplainte\b/'], 'handler' => 'complaint'],
        ['patterns' => ['/\bgeolocali/', '/\bautour de moi\b/', '/\bpres de chez\b/', '/\blocalisation\b/', '/\bcoordonnees\b/', '/\bgps\b/'], 'handler' => 'geolocation'],
        ['patterns' => ['/\b(prix|tarif|cout|coute|euro|eur|dinar|dinars|tnd|dt)\b/'], 'handler' => 'pricing'],
        ['patterns' => ['/\b(moderation|moderer|valider|approuver|sanction)\b/', '/\bstatut\b.*\bservice\b/'], 'handler' => 'moderation'],
        ['patterns' => ['/\bconnexion\b/', '/\bconnecter\b/', '/\blog ?in\b/'], 'handler' => 'login'],
        ['patterns' => ['/\b(contact|assistance|parler a un humain|conseiller)\b/'], 'handler' => 'contact'],
        ['patterns' => ['/\b(donnees|confidentialite|rgpd|vie privee|profil)\b/'], 'handler' => 'privacy'],
        ['patterns' => ['/\b(quels?|liste|affiche|voir|disponibles?|proposes?)\b.*\bservices?\b/', '/\bservices?\s*$/'], 'handler' => 'serviceList'],
    ];

    /**
     * @return array{reply: string, links: array<int, array{label: string, url: string}>, suggestions: array<int, string>}
     */
    public function answer(string $message, ?User $user): array
    {
        $normalized = $this->normalize($message);

        if ($normalized === '') {
            return $this->fallback();
        }

        $category = $this->matchingCategory($normalized);

        foreach (self::INTENTS as $intent) {
            foreach ($intent['patterns'] as $pattern) {
                if (preg_match($pattern, $normalized) === 1) {
                    return $this->{$intent['handler']}($user, $category);
                }
            }
        }

        if ($category !== null) {
            return $this->categoryServices($category);
        }

        return $this->fallback();
    }

    /**
     * @return array{reply: string, links: array<int, array{label: string, url: string}>, suggestions: array<int, string>}
     */
    private function welcome(?User $user, ?ServiceCategory $category): array
    {
        return $this->result(
            'Bonjour ! Je suis l’assistant ServiceHub. Je réponds uniquement à partir des informations et des pages de ServiceHub : catalogue, demandes, devis, messagerie, avis, favoris, réclamations et modération.',
            [['label' => 'Explorer les services', 'url' => route('catalog.index')]],
            ['Quels services sont disponibles ?', 'Comment demander un devis ?', 'Comment fonctionne la géolocalisation ?']
        );
    }

    /**
     * @return array{reply: string, links: array<int, array{label: string, url: string}>, suggestions: array<int, string>}
     */
    private function serviceCount(?User $user, ?ServiceCategory $category): array
    {
        if ($category !== null) {
            $count = $this->publicServicesQuery()->where('category_id', $category->id)->count();

            return $this->result(
                $this->countSentence($count, 'service', 'services', 'dans la catégorie '.$category->name),
                [['label' => 'Voir la catégorie', 'url' => route('catalog.index', ['category' => $category->slug])]]
            );
        }

        $count = $this->publicServicesQuery()->count();

        return $this->result(
            $this->countSentence($count, 'service', 'services'),
            [['label' => 'Voir le catalogue', 'url' => route('catalog.index')]]
        );
    }

    /**
     * @return array{reply: string, links: array<int, array{label: string, url: string}>, suggestions: array<int, string>}
     */
    private function supplierCount(?User $user, ?ServiceCategory $category): array
    {
        $count = SupplierProfile::query()
            ->where('verification_status', SupplierProfile::STATUS_APPROVED)
            ->where('account_status', SupplierProfile::STATUS_ACTIVE)
            ->count();

        return $this->result(
            $this->countSentence($count, 'fournisseur', 'fournisseurs'),
            [['label' => 'Explorer les services', 'url' => route('catalog.index')]]
        );
    }

    /**
     * @return array{reply: string, links: array<int, array{label: string, url: string}>, suggestions: array<int, string>}
     */
    private function reviewCount(?User $user, ?ServiceCategory $category): array
    {
        $count = Review::query()->published()->count();

        return $this->result(
            $this->countSentence($count, 'avis', 'avis'),
            [['label' => 'Explorer les services', 'url' => route('catalog.index')]]
        );
    }

    /**
     * @return array{reply: string, links: array<int, array{label: string, url: string}>, suggestions: array<int, string>}
     */
    private function becomeSupplier(?User $user, ?ServiceCategory $category): array
    {
        $reply = 'Pour devenir fournisseur, créez un compte avec le rôle fournisseur. Votre profil et vos offres sont vérifiés par l’administration avant d’être visibles publiquement.';

        if ($user === null) {
            $links = [['label' => 'S’inscrire', 'url' => route('register')]];
        } elseif ($user->isSupplier()) {
            $links = [
                ['label' => 'Mon profil fournisseur', 'url' => route('suppliers.edit')],
                ['label' => 'Mes services', 'url' => route('services.index')],
            ];
        } else {
            $reply = 'Votre compte actuel est un compte client. Pour proposer des services, utilisez un compte fournisseur distinct ; son profil et ses offres seront vérifiés avant publication.';
            $links = [['label' => 'Mon espace client', 'url' => route('client.dashboard')]];
        }

        return $this->result($reply, $links);
    }

    /**
     * @return array{reply: string, links: array<int, array{label: string, url: string}>, suggestions: array<int, string>}
     */
    private function requestQuote(?User $user, ?ServiceCategory $category): array
    {
        $links = [['label' => 'Explorer les services', 'url' => route('catalog.index')]];

        if ($user === null) {
            $links[] = ['label' => 'Se connecter', 'url' => route('login')];
        } elseif ($user->isClient()) {
            $links[] = ['label' => 'Nouvelle demande', 'url' => route('requests.create')];
        }

        return $this->result(
            'Depuis le catalogue, ouvrez un service puis cliquez sur « Demander un devis ». Vous pouvez sélectionner plusieurs fournisseurs et comparer leurs réponses.',
            $links
        );
    }

    /**
     * @return array{reply: string, links: array<int, array{label: string, url: string}>, suggestions: array<int, string>}
     */
    private function compareQuotes(?User $user, ?ServiceCategory $category): array
    {
        $links = $user === null
            ? [['label' => 'Se connecter', 'url' => route('login')]]
            : [['label' => 'Mes devis', 'url' => route('quotes.index')]];

        return $this->result(
            'Les devis reçus sont regroupés dans « Devis ». Le client peut les comparer et en accepter un seul ; les fournisseurs ne voient pas les devis de leurs concurrents.',
            $links
        );
    }

    /**
     * @return array{reply: string, links: array<int, array{label: string, url: string}>, suggestions: array<int, string>}
     */
    private function myRequests(?User $user, ?ServiceCategory $category): array
    {
        if ($user === null) {
            return $this->result(
                'Connectez-vous pour consulter vos demandes de service.',
                [['label' => 'Se connecter', 'url' => route('login')]]
            );
        }

        if (! $user->isClient()) {
            return $this->result('Seuls les clients peuvent consulter leurs demandes de service.');
        }

        return $this->result(
            'Vos demandes et leur statut sont disponibles dans votre espace client.',
            [['label' => 'Mes demandes', 'url' => route('requests.index')]]
        );
    }

    /**
     * @return array{reply: string, links: array<int, array{label: string, url: string}>, suggestions: array<int, string>}
     */
    private function messaging(?User $user, ?ServiceCategory $category): array
    {
        return $this->result(
            'La messagerie permet d’échanger avec le fournisseur après l’acceptation d’un devis. Elle est accessible depuis « Messages » pour les participants à la demande.',
            $user === null
                ? [['label' => 'Se connecter', 'url' => route('login')]]
                : [['label' => 'Ouvrir les messages', 'url' => route('conversations.index')]]
        );
    }

    /**
     * @return array{reply: string, links: array<int, array{label: string, url: string}>, suggestions: array<int, string>}
     */
    private function review(?User $user, ?ServiceCategory $category): array
    {
        return $this->result(
            'Un avis peut être publié une seule fois par demande terminée. Les avis sont visibles publiquement après modération.',
            $user !== null && $user->isClient()
                ? [['label' => 'Mes demandes', 'url' => route('requests.index')]]
                : [['label' => 'Explorer les services', 'url' => route('catalog.index')]]
        );
    }

    /**
     * @return array{reply: string, links: array<int, array{label: string, url: string}>, suggestions: array<int, string>}
     */
    private function favorites(?User $user, ?ServiceCategory $category): array
    {
        return $this->result(
            'Vous pouvez ajouter un fournisseur en favori depuis sa fiche, puis retrouver la liste dans « Favoris ».',
            $user !== null && $user->isClient()
                ? [['label' => 'Mes favoris', 'url' => route('favorites.index')]]
                : [['label' => 'Se connecter', 'url' => route('login')]]
        );
    }

    /**
     * @return array{reply: string, links: array<int, array{label: string, url: string}>, suggestions: array<int, string>}
     */
    private function complaint(?User $user, ?ServiceCategory $category): array
    {
        return $this->result(
            'En cas de problème avec une prestation, vous pouvez déposer une réclamation depuis votre espace client, avec ou sans demande associée.',
            $user !== null && $user->isClient()
                ? [['label' => 'Nouvelle réclamation', 'url' => route('complaints.create')]]
                : [['label' => 'Se connecter', 'url' => route('login')]]
        );
    }

    /**
     * @return array{reply: string, links: array<int, array{label: string, url: string}>, suggestions: array<int, string>}
     */
    private function geolocation(?User $user, ?ServiceCategory $category): array
    {
        return $this->result(
            'Le bouton « Autour de moi » utilise votre position uniquement pour filtrer les services. Si vous ne l’autorisez pas, les filtres par gouvernorat et par ville restent disponibles. Les coordonnées précises ne sont jamais affichées publiquement.',
            [['label' => 'Filtrer les services', 'url' => route('catalog.index')]]
        );
    }

    /**
     * @return array{reply: string, links: array<int, array{label: string, url: string}>, suggestions: array<int, string>}
     */
    private function pricing(?User $user, ?ServiceCategory $category): array
    {
        return $this->result(
            'Les prix sont affichés en dinars tunisiens (DT) sur les offres. Certaines prestations indiquent « Sur devis » lorsque le tarif dépend de la demande.',
            [['label' => 'Comparer les services', 'url' => route('catalog.index')]]
        );
    }

    /**
     * @return array{reply: string, links: array<int, array{label: string, url: string}>, suggestions: array<int, string>}
     */
    private function moderation(?User $user, ?ServiceCategory $category): array
    {
        if ($user !== null && $user->isAdmin()) {
            return $this->result(
                'L’administration valide les profils fournisseurs, les offres, les avis et traite les réclamations et sanctions.',
                [['label' => 'Ouvrir l’administration', 'url' => route('admin.dashboard')]]
            );
        }

        return $this->result(
            'Les profils fournisseurs et les offres sont vérifiés par l’administration. Seules les offres approuvées apparaissent dans le catalogue public.',
            [['label' => 'En savoir plus', 'url' => route('about')]]
        );
    }

    /**
     * @return array{reply: string, links: array<int, array{label: string, url: string}>, suggestions: array<int, string>}
     */
    private function login(?User $user, ?ServiceCategory $category): array
    {
        if ($user === null) {
            return $this->result(
                'Connectez-vous pour envoyer des demandes, comparer des devis, discuter, laisser un avis ou gérer vos favoris.',
                [
                    ['label' => 'Se connecter', 'url' => route('login')],
                    ['label' => 'S’inscrire', 'url' => route('register')],
                ]
            );
        }

        return $this->result(
            'Vous êtes déjà connecté. Vos informations personnelles et vos préférences sont dans votre profil.',
            [['label' => 'Mon profil', 'url' => route('profile.edit')]]
        );
    }

    /**
     * @return array{reply: string, links: array<int, array{label: string, url: string}>, suggestions: array<int, string>}
     */
    private function contact(?User $user, ?ServiceCategory $category): array
    {
        return $this->result(
            'Ce chatbot est limité aux informations de ServiceHub et ne remplace pas un conseiller. La page À propos présente la plateforme et son fonctionnement.',
            [['label' => 'Lire la page À propos', 'url' => route('about')]]
        );
    }

    /**
     * @return array{reply: string, links: array<int, array{label: string, url: string}>, suggestions: array<int, string>}
     */
    private function privacy(?User $user, ?ServiceCategory $category): array
    {
        $links = [['label' => 'En savoir plus', 'url' => route('about')]];

        if ($user !== null) {
            $links[] = ['label' => 'Gérer mon profil', 'url' => route('profile.edit')];
        }

        return $this->result(
            'Les coordonnées géographiques enregistrées servent uniquement au filtrage et au rapprochement local. Elles ne sont pas affichées sur les pages publiques.',
            $links
        );
    }

    /**
     * @return array{reply: string, links: array<int, array{label: string, url: string}>, suggestions: array<int, string>}
     */
    private function serviceList(?User $user, ?ServiceCategory $category): array
    {
        if ($category !== null) {
            return $this->categoryServices($category);
        }

        $services = $this->publicServicesQuery()
            ->orderByDesc('created_at')
            ->orderByDesc('id')
            ->limit(4)
            ->get(['id', 'title', 'slug']);

        if ($services->isEmpty()) {
            return $this->result(
                'Aucun service validé n’est publié pour le moment.',
                [['label' => 'Voir le catalogue', 'url' => route('catalog.index')]]
            );
        }

        return $this->result(
            'Voici les services validés actuellement visibles :'."\n".$services->map(fn (Service $service): string => '• '.$service->title)->implode("\n"),
            $this->serviceLinks($services)
        );
    }

    /**
     * @return array{reply: string, links: array<int, array{label: string, url: string}>, suggestions: array<int, string>}
     */
    private function categoryServices(ServiceCategory $category): array
    {
        $services = $this->publicServicesQuery()
            ->where('category_id', $category->id)
            ->orderByDesc('created_at')
            ->orderByDesc('id')
            ->limit(4)
            ->get(['id', 'title', 'slug']);

        $catalogLink = ['label' => 'Voir la catégorie', 'url' => route('catalog.index', ['category' => $category->slug])];

        if ($services->isEmpty()) {
            return $this->result(
                'Aucun service validé n’est publié dans la catégorie '.$category->name.' pour le moment.',
                [$catalogLink]
            );
        }

        return $this->result(
            'Dans la catégorie '.$category->name.', voici les services validés :'."\n".$services->map(fn (Service $service): string => '• '.$service->title)->implode("\n"),
            [$catalogLink, ...$this->serviceLinks($services)]
        );
    }

    /**
     * @return array{reply: string, links: array<int, array{label: string, url: string}>, suggestions: array<int, string>}
     */
    private function fallback(): array
    {
        return $this->result(
            'Je ne peux répondre qu’aux questions sur ServiceHub : catalogue, demandes, devis, messagerie, avis, favoris, réclamations, confidentialité et modération. Je ne connais pas la réponse à cette question.',
            [
                ['label' => 'Explorer les services', 'url' => route('catalog.index')],
                ['label' => 'À propos de ServiceHub', 'url' => route('about')],
            ],
            ['Quels services sont disponibles ?', 'Comment demander un devis ?', 'Comment fonctionne la géolocalisation ?']
        );
    }

    /**
     * @param  Collection<int, Service>  $services
     * @return array<int, array{label: string, url: string}>
     */
    private function serviceLinks($services): array
    {
        return $services
            ->map(fn (Service $service): array => [
                'label' => $service->title,
                'url' => route('catalog.service', $service->slug),
            ])
            ->all();
    }

    /**
     * @return Builder<Service>
     */
    private function publicServicesQuery(): Builder
    {
        return Service::query()
            ->approved()
            ->whereHas('supplier.supplierProfile', function (Builder $query): void {
                $query
                    ->where('verification_status', SupplierProfile::STATUS_APPROVED)
                    ->where('account_status', SupplierProfile::STATUS_ACTIVE);
            });
    }

    private function matchingCategory(string $normalized): ?ServiceCategory
    {
        $categories = ServiceCategory::query()->active()->orderBy('name')->get(['id', 'name', 'slug']);
        $best = null;
        $bestLength = 0;

        foreach ($categories as $category) {
            $name = $this->normalize($category->name);

            if ($name === '' || preg_match('/\b'.preg_quote($name, '/').'\b/', $normalized) !== 1) {
                continue;
            }

            if (mb_strlen($name) > $bestLength) {
                $best = $category;
                $bestLength = mb_strlen($name);
            }
        }

        return $best;
    }

    private function countSentence(int $count, string $singular, string $plural, string $suffix = ''): string
    {
        $subject = $count === 1 ? $singular : $plural;
        $verb = $count === 1 ? 'est' : 'sont';
        $context = $suffix === '' ? '' : ' '.$suffix;

        if ($count === 0) {
            return 'Aucun '.$singular.' n’est publié'.$context.' pour le moment.';
        }

        return $count.' '.$subject.' '.$verb.' publié'.($count === 1 ? '' : 's').$context.'.';
    }

    private function normalize(string $value): string
    {
        $value = str_replace(['’', '‘'], "'", $value);
        $value = Str::ascii(Str::lower($value));
        $value = (string) preg_replace('/[^a-z0-9\']+/', ' ', $value);

        return trim((string) preg_replace('/\s+/', ' ', $value));
    }

    /**
     * @param  array<int, array{label: string, url: string}>  $links
     * @param  array<int, string>  $suggestions
     * @return array{reply: string, links: array<int, array{label: string, url: string}>, suggestions: array<int, string>}
     */
    private function result(string $reply, array $links = [], array $suggestions = []): array
    {
        return [
            'reply' => $reply,
            'links' => $links,
            'suggestions' => $suggestions,
        ];
    }
}
