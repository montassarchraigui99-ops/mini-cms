<?php if (isset($component)) { $__componentOriginal23a33f287873b564aaf305a1526eada4 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal23a33f287873b564aaf305a1526eada4 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.layout','data' => ['title' => ''.e($complaint->subject).' — ServiceHub']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('layout'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['title' => ''.e($complaint->subject).' — ServiceHub']); ?>
    <div class="mx-auto max-w-3xl space-y-6">
        <section class="rounded-2xl border border-slate-200 bg-white p-6 shadow-sm">
            <div class="flex flex-wrap items-start justify-between gap-4">
                <div>
                    <h1 class="text-2xl font-bold"><?php echo e($complaint->subject); ?></h1>
                    <p class="mt-2 text-sm text-slate-500">Déposée le <?php echo e($complaint->created_at->format('d/m/Y à H:i')); ?></p>
                </div>
                <span class="rounded-full bg-slate-100 px-3 py-1 text-xs font-semibold text-slate-700"><?php echo e(ucfirst($complaint->status)); ?></span>
            </div>

            <?php if($complaint->request): ?>
                <p class="mt-4 text-sm text-slate-600">
                    Demande associée :
                    <a href="<?php echo e(route('requests.show', $complaint->request)); ?>" class="font-semibold text-indigo-600 hover:underline"><?php echo e($complaint->request->title); ?></a>
                </p>
            <?php endif; ?>

            <p class="mt-5 whitespace-pre-line text-sm text-slate-700"><?php echo e($complaint->description); ?></p>
        </section>

        <section class="rounded-2xl border border-slate-200 bg-white p-6 shadow-sm">
            <h2 class="text-lg font-semibold">Réponse de l’administration</h2>
            <?php if($complaint->decision): ?>
                <p class="mt-3 whitespace-pre-line text-sm text-slate-700"><?php echo e($complaint->decision); ?></p>
                <?php if($complaint->admin): ?> <p class="mt-2 text-xs text-slate-500">Traité par <?php echo e($complaint->admin->name); ?></p> <?php endif; ?>
            <?php else: ?>
                <p class="mt-3 text-sm text-slate-600">Votre réclamation est en cours d’examen.</p>
            <?php endif; ?>
        </section>

        <a href="<?php echo e(route('complaints.index')); ?>" class="inline-block text-sm font-semibold text-indigo-600 hover:underline">← Toutes mes réclamations</a>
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
<?php /**PATH C:\Users\Administrator\Desktop\projet d'integration\resources\views/complaints/show.blade.php ENDPATH**/ ?>