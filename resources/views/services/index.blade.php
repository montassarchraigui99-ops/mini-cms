<?php if (isset($component)) { $__componentOriginal23a33f287873b564aaf305a1526eada4 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal23a33f287873b564aaf305a1526eada4 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.layout','data' => ['title' => 'Mes services — ServiceHub']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('layout'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['title' => 'Mes services — ServiceHub']); ?>
    <div class="mb-8 flex flex-wrap items-center justify-between gap-4">
        <div>
            <h1 class="text-3xl font-bold">Mes services</h1>
            <p class="mt-2 text-sm text-slate-600">Créez vos offres puis soumettez-les à la validation administrative.</p>
        </div>
        <a href="<?php echo e(route('services.create')); ?>" class="rounded-lg bg-indigo-600 px-4 py-3 text-sm font-semibold text-white hover:bg-indigo-700">Nouveau service</a>
    </div>

    <div class="space-y-4">
        <?php $__empty_1 = true; $__currentLoopData = $services; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $service): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
            <article class="flex flex-wrap items-center justify-between gap-4 rounded-2xl border border-slate-200 bg-white p-5 shadow-sm">
                <div>
                    <h2 class="font-semibold"><?php echo e($service->title); ?></h2>
                    <p class="mt-1 text-sm text-slate-600"><?php echo e($service->category?->name); ?> · <?php echo e($service->priceLabel()); ?></p>
                    <?php if($service->status === \App\Models\Service::STATUS_REJECTED && $service->rejection_reason): ?>
                        <p class="mt-2 text-sm text-rose-600">Motif : <?php echo e($service->rejection_reason); ?></p>
                    <?php endif; ?>
                </div>

                <div class="flex flex-wrap items-center gap-3">
                    <span class="rounded-full bg-slate-100 px-3 py-1 text-xs font-semibold text-slate-700"><?php echo e(ucfirst($service->status)); ?></span>
                    <a href="<?php echo e(route('services.edit', $service)); ?>" class="text-sm font-semibold text-indigo-600 hover:underline">Modifier</a>

                    <?php if(in_array($service->status, [\App\Models\Service::STATUS_DRAFT, \App\Models\Service::STATUS_REJECTED], true)): ?>
                        <form method="POST" action="<?php echo e(route('services.submit', $service)); ?>">
                            <?php echo csrf_field(); ?>
                            <button type="submit" class="text-sm font-semibold text-indigo-600 hover:underline">Soumettre</button>
                        </form>
                    <?php endif; ?>

                    <form method="POST" action="<?php echo e(route('services.destroy', $service)); ?>" onsubmit="return confirm('Supprimer ce service ?');">
                        <?php echo csrf_field(); ?>
                        <?php echo method_field('DELETE'); ?>
                        <button type="submit" class="text-sm font-semibold text-rose-600 hover:underline">Supprimer</button>
                    </form>
                </div>
            </article>
        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
            <div class="rounded-2xl border border-dashed border-slate-300 bg-white p-10 text-center text-sm text-slate-600">
                Vous n’avez pas encore créé de service.
            </div>
        <?php endif; ?>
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
<?php /**PATH C:\Users\Administrator\Desktop\projet d'integration\resources\views/services/index.blade.php ENDPATH**/ ?>