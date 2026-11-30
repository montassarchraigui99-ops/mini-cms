<?php if (isset($component)) { $__componentOriginal23a33f287873b564aaf305a1526eada4 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal23a33f287873b564aaf305a1526eada4 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.layout','data' => ['title' => 'Mes favoris — ServiceHub']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('layout'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['title' => 'Mes favoris — ServiceHub']); ?>
    <div class="mb-8">
        <h1 class="text-3xl font-bold">Fournisseurs favoris</h1>
        <p class="mt-2 text-sm text-slate-600">Retrouvez rapidement les professionnels qui vous intéressent.</p>
    </div>

    <div class="grid gap-4 sm:grid-cols-2 lg:grid-cols-3">
        <?php $__empty_1 = true; $__currentLoopData = $favorites; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $favorite): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
            <article class="flex h-full flex-col rounded-2xl border border-slate-200 bg-white p-5 shadow-sm">
                <h2 class="font-semibold"><?php echo e($favorite->supplier->supplierProfile?->business_name ?? $favorite->supplier->name); ?></h2>
                <p class="mt-1 text-sm text-slate-600"><?php echo e($favorite->supplier->governorate); ?> · <?php echo e($favorite->supplier->city); ?></p>

                <?php if($favorite->supplier->supplierProfile?->rating_avg > 0): ?>
                    <p class="mt-2 text-sm text-amber-600">★ <?php echo e(number_format((float) $favorite->supplier->supplierProfile->rating_avg, 1)); ?></p>
                <?php endif; ?>

                <div class="mt-auto flex flex-wrap gap-3 pt-5">
                    <a href="<?php echo e(route('suppliers.show', $favorite->supplier)); ?>" class="text-sm font-semibold text-indigo-600 hover:underline">Voir le profil →</a>
                    <form method="POST" action="<?php echo e(route('favorites.destroy', $favorite)); ?>">
                        <?php echo csrf_field(); ?>
                        <?php echo method_field('DELETE'); ?>
                        <button type="submit" class="text-sm font-semibold text-rose-600 hover:underline">Retirer</button>
                    </form>
                </div>
            </article>
        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
            <div class="sm:col-span-2 lg:col-span-3 rounded-2xl border border-dashed border-slate-300 bg-white p-10 text-center text-sm text-slate-600">
                Vous n’avez pas encore ajouté de fournisseur aux favoris.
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
<?php /**PATH C:\Users\Administrator\Desktop\projet d'integration\resources\views/favorites/index.blade.php ENDPATH**/ ?>