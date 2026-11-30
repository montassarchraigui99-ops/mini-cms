<?php if (isset($component)) { $__componentOriginal23a33f287873b564aaf305a1526eada4 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal23a33f287873b564aaf305a1526eada4 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.layout','data' => ['title' => 'Administration — ServiceHub']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('layout'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['title' => 'Administration — ServiceHub']); ?>
    <div class="mb-8">
        <h1 class="text-3xl font-bold">Tableau de bord administrateur</h1>
        <p class="mt-2 text-sm text-slate-600">Modération des fournisseurs, services, avis et réclamations.</p>
    </div>

    <nav class="mb-8 flex flex-wrap gap-2">
        <a href="<?php echo e(route('admin.suppliers.index')); ?>" class="rounded-lg bg-indigo-600 px-4 py-2 text-sm font-semibold text-white">Fournisseurs</a>
        <a href="<?php echo e(route('admin.services.index')); ?>" class="rounded-lg border border-slate-300 px-4 py-2 text-sm font-semibold hover:bg-slate-50">Services</a>
        <a href="<?php echo e(route('admin.categories.index')); ?>" class="rounded-lg border border-slate-300 px-4 py-2 text-sm font-semibold hover:bg-slate-50">Catégories</a>
        <a href="<?php echo e(route('admin.complaints.index')); ?>" class="rounded-lg border border-slate-300 px-4 py-2 text-sm font-semibold hover:bg-slate-50">Réclamations</a>
        <a href="<?php echo e(route('admin.reviews.index')); ?>" class="rounded-lg border border-slate-300 px-4 py-2 text-sm font-semibold hover:bg-slate-50">Avis</a>
    </nav>

    <div class="grid gap-4 sm:grid-cols-3">
        <div class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm">
            <p class="text-2xl font-bold text-indigo-600"><?php echo e($counts['suppliers']); ?></p>
            <p class="text-sm text-slate-600">Fournisseurs agréés</p>
        </div>
        <div class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm">
            <p class="text-2xl font-bold text-indigo-600"><?php echo e($counts['services']); ?></p>
            <p class="text-sm text-slate-600">Services publiés</p>
        </div>
        <div class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm">
            <p class="text-2xl font-bold text-indigo-600"><?php echo e($counts['complaints']); ?></p>
            <p class="text-sm text-slate-600">Réclamations ouvertes</p>
        </div>
    </div>

    <div class="mt-8 grid gap-6 lg:grid-cols-2">
        <section class="rounded-2xl border border-slate-200 bg-white p-6 shadow-sm">
            <h2 class="text-lg font-semibold">Fournisseurs en attente</h2>
            <div class="mt-4 space-y-3">
                <?php $__empty_1 = true; $__currentLoopData = $pendingSuppliers; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $profile): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                    <div class="rounded-xl border border-slate-100 bg-slate-50 p-4">
                        <p class="font-semibold"><?php echo e($profile->business_name); ?></p>
                        <p class="text-sm text-slate-600"><?php echo e($profile->user->name); ?> · <?php echo e($profile->user->city); ?></p>
                        <a href="<?php echo e(route('admin.suppliers.index')); ?>" class="mt-2 inline-block text-sm font-semibold text-indigo-600 hover:underline">Traiter la candidature →</a>
                    </div>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                    <p class="text-sm text-slate-600">Aucune candidature en attente.</p>
                <?php endif; ?>
            </div>
        </section>

        <section class="rounded-2xl border border-slate-200 bg-white p-6 shadow-sm">
            <h2 class="text-lg font-semibold">Services en attente</h2>
            <div class="mt-4 space-y-3">
                <?php $__empty_1 = true; $__currentLoopData = $pendingServices; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $service): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                    <div class="rounded-xl border border-slate-100 bg-slate-50 p-4">
                        <p class="font-semibold"><?php echo e($service->title); ?></p>
                        <p class="text-sm text-slate-600"><?php echo e($service->supplier->name); ?> · <?php echo e($service->category?->name); ?></p>
                        <a href="<?php echo e(route('admin.services.index')); ?>" class="mt-2 inline-block text-sm font-semibold text-indigo-600 hover:underline">Modérer →</a>
                    </div>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                    <p class="text-sm text-slate-600">Aucun service en attente.</p>
                <?php endif; ?>
            </div>
        </section>
    </div>

    <section class="mt-6 rounded-2xl border border-slate-200 bg-white p-6 shadow-sm">
        <h2 class="text-lg font-semibold">Réclamations ouvertes</h2>
        <div class="mt-4 space-y-3">
            <?php $__empty_1 = true; $__currentLoopData = $openComplaints; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $complaint): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                <a href="<?php echo e(route('admin.complaints.show', $complaint)); ?>" class="flex flex-wrap items-center justify-between gap-3 rounded-xl border border-slate-100 bg-slate-50 p-4 hover:border-indigo-300">
                    <span class="font-semibold"><?php echo e($complaint->subject); ?></span>
                    <span class="text-sm text-slate-600"><?php echo e($complaint->client->name); ?> · <?php echo e($complaint->created_at->format('d/m/Y')); ?></span>
                </a>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                <p class="text-sm text-slate-600">Aucune réclamation ouverte.</p>
            <?php endif; ?>
        </div>
    </section>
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
<?php /**PATH C:\Users\Administrator\Desktop\projet d'integration\resources\views/admin/dashboard.blade.php ENDPATH**/ ?>