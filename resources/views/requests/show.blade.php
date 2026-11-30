<?php if (isset($component)) { $__componentOriginal23a33f287873b564aaf305a1526eada4 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal23a33f287873b564aaf305a1526eada4 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.layout','data' => ['title' => ''.e($request->title).' — ServiceHub']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('layout'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['title' => ''.e($request->title).' — ServiceHub']); ?>
    <div class="grid gap-6 lg:grid-cols-3">
        <section class="lg:col-span-2 space-y-6">
            <div class="rounded-2xl border border-slate-200 bg-white p-6 shadow-sm">
                <div class="flex flex-wrap items-start justify-between gap-4">
                    <div>
                        <p class="text-xs font-semibold uppercase tracking-wide text-indigo-600"><?php echo e($request->category?->name); ?></p>
                        <h1 class="mt-2 text-2xl font-bold"><?php echo e($request->title); ?></h1>
                        <p class="mt-2 text-sm text-slate-500">
                            <?php echo e($request->client->name); ?> · <?php echo e($request->created_at->format('d/m/Y à H:i')); ?>

                            <?php if($request->desired_date): ?> · Souhaité le <?php echo e($request->desired_date->format('d/m/Y')); ?> <?php endif; ?>
                        </p>
                    </div>
                    <span class="rounded-full bg-indigo-50 px-3 py-1 text-xs font-semibold text-indigo-700"><?php echo e(\App\Models\ServiceRequest::label($request->status)); ?></span>
                </div>

                <p class="mt-5 whitespace-pre-line text-sm text-slate-700"><?php echo e($request->description); ?></p>

                <?php if($request->service): ?>
                    <p class="mt-4 text-sm text-slate-600">
                        Service associé :
                        <a href="<?php echo e(route('catalog.service', $request->service->slug)); ?>" class="font-semibold text-indigo-600 hover:underline"><?php echo e($request->service->title); ?></a>
                    </p>
                <?php endif; ?>

                <div class="mt-6 flex flex-wrap gap-3 border-t border-slate-100 pt-5">
                    <?php if (app(\Illuminate\Contracts\Auth\Access\Gate::class)->check('cancel', $request)): ?>
                        <form method="POST" action="<?php echo e(route('requests.cancel', $request)); ?>">
                            <?php echo csrf_field(); ?>
                            <button type="submit" class="rounded-lg border border-slate-300 px-4 py-2 text-sm font-semibold hover:bg-slate-50">Annuler la demande</button>
                        </form>
                    <?php endif; ?>

                    <?php if (app(\Illuminate\Contracts\Auth\Access\Gate::class)->check('start', $request)): ?>
                        <form method="POST" action="<?php echo e(route('requests.start', $request)); ?>">
                            <?php echo csrf_field(); ?>
                            <button type="submit" class="rounded-lg bg-indigo-600 px-4 py-2 text-sm font-semibold text-white hover:bg-indigo-700">Démarrer la prestation</button>
                        </form>
                    <?php endif; ?>

                    <?php if (app(\Illuminate\Contracts\Auth\Access\Gate::class)->check('complete', $request)): ?>
                        <form method="POST" action="<?php echo e(route('requests.complete', $request)); ?>">
                            <?php echo csrf_field(); ?>
                            <button type="submit" class="rounded-lg bg-indigo-600 px-4 py-2 text-sm font-semibold text-white hover:bg-indigo-700">Terminer la prestation</button>
                        </form>
                    <?php endif; ?>

                    <?php if (app(\Illuminate\Contracts\Auth\Access\Gate::class)->check('create', [\App\Models\Quote::class, $request])): ?>
                        <a href="<?php echo e(route('quotes.create', $request)); ?>" class="rounded-lg bg-indigo-600 px-4 py-2 text-sm font-semibold text-white hover:bg-indigo-700">Envoyer un devis</a>
                    <?php endif; ?>

                    <?php if (app(\Illuminate\Contracts\Auth\Access\Gate::class)->check('create', [\App\Models\Review::class, $request])): ?>
                        <a href="<?php echo e(route('reviews.create', $request)); ?>" class="rounded-lg border border-emerald-300 bg-emerald-50 px-4 py-2 text-sm font-semibold text-emerald-700 hover:bg-emerald-100">Publier un avis</a>
                    <?php elseif($request->review): ?>
                        <p class="text-sm text-emerald-700">Avis publié : ★ <?php echo e($request->review->rating); ?>/5</p>
                    <?php endif; ?>

                    <?php if($request->conversation): ?>
                        <a href="<?php echo e(route('conversations.show', $request->conversation)); ?>" class="rounded-lg border border-slate-300 px-4 py-2 text-sm font-semibold hover:bg-slate-50">Ouvrir la messagerie</a>
                    <?php endif; ?>
                </div>
            </div>

            <section class="rounded-2xl border border-slate-200 bg-white p-6 shadow-sm">
                <h2 class="text-lg font-semibold">Devis reçus</h2>
                <div class="mt-4 space-y-3">
                    <?php $__empty_1 = true; $__currentLoopData = $request->quotes; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $quote): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                        <article class="rounded-xl border border-slate-100 bg-slate-50 p-4">
                            <div class="flex flex-wrap items-start justify-between gap-3">
                                <div>
                                    <p class="font-semibold"><?php echo e($quote->supplier->supplierProfile?->business_name ?? $quote->supplier->name); ?></p>
                                    <p class="mt-1 text-lg font-bold text-indigo-700"><?php echo e($quote->priceLabel()); ?></p>
                                </div>
                                <span class="rounded-full bg-white px-3 py-1 text-xs font-semibold text-slate-600"><?php echo e(ucfirst($quote->status)); ?></span>
                            </div>
                            <p class="mt-3 whitespace-pre-line text-sm text-slate-700"><?php echo e($quote->description); ?></p>
                            <p class="mt-2 text-xs text-slate-500">
                                <?php if($quote->duration_days): ?> Durée : <?php echo e($quote->duration_days); ?> jour(s). <?php endif; ?>
                                Validité : <?php echo e($quote->valid_until->format('d/m/Y')); ?>

                            </p>

                            <?php if (app(\Illuminate\Contracts\Auth\Access\Gate::class)->check('accept', $quote)): ?>
                                <div class="mt-4 flex flex-wrap gap-3">
                                    <form method="POST" action="<?php echo e(route('quotes.accept', $quote)); ?>">
                                        <?php echo csrf_field(); ?>
                                        <button type="submit" class="rounded-lg bg-emerald-600 px-4 py-2 text-sm font-semibold text-white hover:bg-emerald-700">Accepter</button>
                                    </form>
                                    <form method="POST" action="<?php echo e(route('quotes.decline', $quote)); ?>">
                                        <?php echo csrf_field(); ?>
                                        <button type="submit" class="rounded-lg border border-slate-300 px-4 py-2 text-sm font-semibold hover:bg-white">Refuser</button>
                                    </form>
                                </div>
                            <?php endif; ?>
                        </article>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                        <p class="text-sm text-slate-600">Aucun devis pour le moment.</p>
                    <?php endif; ?>
                </div>
            </section>

            <section class="rounded-2xl border border-slate-200 bg-white p-6 shadow-sm">
                <h2 class="text-lg font-semibold">Historique</h2>
                <ol class="mt-4 space-y-2 text-sm text-slate-600">
                    <?php $__empty_1 = true; $__currentLoopData = $request->histories; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $history): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                        <li class="rounded-lg bg-slate-50 p-3">
                            <?php echo e(\App\Models\ServiceRequest::label($history->from_status)); ?> → <?php echo e(\App\Models\ServiceRequest::label($history->to_status)); ?>

                            <span class="text-slate-400">· <?php echo e($history->created_at->format('d/m/Y H:i')); ?></span>
                        </li>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                        <li>Aucun changement de statut.</li>
                    <?php endif; ?>
                </ol>
            </section>
        </section>

        <aside class="space-y-4">
            <div class="rounded-2xl border border-slate-200 bg-white p-6 shadow-sm">
                <h2 class="text-lg font-semibold">Fournisseur retenu</h2>
                <?php if($request->supplier): ?>
                    <p class="mt-3 font-semibold"><?php echo e($request->supplier->supplierProfile?->business_name ?? $request->supplier->name); ?></p>
                    <p class="text-sm text-slate-600"><?php echo e($request->supplier->city); ?></p>
                    <a href="<?php echo e(route('suppliers.show', $request->supplier)); ?>" class="mt-3 inline-block text-sm font-semibold text-indigo-600 hover:underline">Voir le profil →</a>
                <?php else: ?>
                    <p class="mt-3 text-sm text-slate-600">Aucun devis accepté.</p>
                <?php endif; ?>
            </div>

            <div class="rounded-2xl border border-slate-200 bg-white p-6 shadow-sm">
                <h2 class="text-lg font-semibold">Fournisseurs consultés</h2>
                <ul class="mt-3 space-y-2 text-sm text-slate-600">
                    <?php $__empty_1 = true; $__currentLoopData = $request->recipients; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $recipient): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                        <li><?php echo e($recipient->supplier->supplierProfile?->business_name ?? $recipient->supplier->name); ?></li>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                        <li>Aucun destinataire enregistré.</li>
                    <?php endif; ?>
                </ul>
            </div>

            <a href="<?php echo e(route('complaints.create', ['request_id' => $request->id])); ?>" class="block rounded-lg border border-slate-300 px-4 py-2 text-center text-sm font-semibold hover:bg-slate-50">Déposer une réclamation</a>
        </aside>
    </div>
 <?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginal23a33f287873b564aaf305a1526eada4)): ?>
<?php $attributes = $__attributesOriginal23a33f287873b564aaf305a1526eada4; ?>
<?php unset($__attributesOriginal23a33f287873b564aaf305a1526eada4); ?>
<?php endif; ?>
<?php if (isset($__componentOriginal23a33f287873b564aaf305a1526eada4)): ?>
<?php $component = $__componentOriginal23a33f287873b564aaf305a1526eada4; ?>
<?php unset($__componentOriginal23a33f287873b564aaf305a1526eada4); ?>
<?php endif; ?>
<?php /**PATH C:\Users\Administrator\Desktop\projet d'integration\resources\views/requests/show.blade.php ENDPATH**/ ?>