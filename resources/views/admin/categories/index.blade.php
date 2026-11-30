<?php if (isset($component)) { $__componentOriginal23a33f287873b564aaf305a1526eada4 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal23a33f287873b564aaf305a1526eada4 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.layout','data' => ['title' => 'Catégories — Administration ServiceHub']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('layout'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['title' => 'Catégories — Administration ServiceHub']); ?>
    <div class="mb-8 flex flex-wrap items-center justify-between gap-4">
        <div>
            <h1 class="text-2xl font-bold">Catégories de services</h1>
            <p class="mt-1 text-sm text-slate-600">Organisez le catalogue public.</p>
        </div>
        <a href="<?php echo e(route('admin.categories.create')); ?>" class="rounded-lg bg-indigo-600 px-4 py-2 text-sm font-semibold text-white hover:bg-indigo-700">Nouvelle catégorie</a>
    </div>

    <div class="overflow-x-auto rounded-2xl border border-slate-200 bg-white shadow-sm">
        <table class="w-full text-left text-sm">
            <thead class="bg-slate-50 text-xs uppercase text-slate-500">
                <tr>
                    <th class="p-4">Nom</th>
                    <th class="p-4">Slug</th>
                    <th class="p-4">Parent</th>
                    <th class="p-4">Statut</th>
                    <th class="p-4">Actions</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-100">
                <?php $__empty_1 = true; $__currentLoopData = $categories; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $category): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                    <tr>
                        <td class="p-4 font-semibold"><?php echo e($category->name); ?></td>
                        <td class="p-4 text-slate-600"><?php echo e($category->slug); ?></td>
                        <td class="p-4 text-slate-600"><?php echo e($category->parent?->name ?? '—'); ?></td>
                        <td class="p-4 text-slate-600"><?php echo e($category->is_active ? 'Active' : 'Inactive'); ?></td>
                        <td class="p-4">
                            <div class="flex flex-wrap gap-3">
                                <a href="<?php echo e(route('admin.categories.edit', $category)); ?>" class="font-semibold text-indigo-600 hover:underline">Modifier</a>
                                <form method="POST" action="<?php echo e(route('admin.categories.destroy', $category)); ?>" onsubmit="return confirm('Supprimer cette catégorie ?');">
                                    <?php echo csrf_field(); ?>
                                    <?php echo method_field('DELETE'); ?>
                                    <button type="submit" class="font-semibold text-rose-600 hover:underline">Supprimer</button>
                                </form>
                            </div>
                            <?php if(session('errors')?->first('category')): ?>
                                <p class="mt-1 text-xs text-rose-600"><?php echo e(session('errors')->first('category')); ?></p>
                            <?php endif; ?>
                        </td>
                    </tr>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                    <tr><td colspan="5" class="p-6 text-center text-slate-600">Aucune catégorie.</td></tr>
                <?php endif; ?>
            </tbody>
        </table>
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
<?php /**PATH C:\Users\Administrator\Desktop\projet d'integration\resources\views/admin/categories/index.blade.php ENDPATH**/ ?>