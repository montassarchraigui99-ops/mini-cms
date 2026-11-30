<?php if (isset($component)) { $__componentOriginal23a33f287873b564aaf305a1526eada4 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal23a33f287873b564aaf305a1526eada4 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.layout','data' => ['title' => 'Services — Administration ServiceHub']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('layout'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['title' => 'Services — Administration ServiceHub']); ?>
    <div class="mb-8">
        <h1 class="text-2xl font-bold">Modération des services</h1>
        <p class="mt-1 text-sm text-slate-600">Seuls les services approuvés apparaissent dans le catalogue public.</p>
    </div>

    <div class="space-y-4">
        <?php $__empty_1 = true; $__currentLoopData = $services; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $service): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
            <article class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm">
                <div class="flex flex-wrap items-start justify-between gap-4">
                    <div>
                        <h2 class="font-semibold"><?php echo e($service->title); ?></h2>
                        <p class="mt-1 text-sm text-slate-600"><?php echo e($service->supplier->name); ?> · <?php echo e($service->category?->name); ?> · <?php echo e($service->priceLabel()); ?></p>
                        <p class="mt-1 text-xs text-slate-500">Statut : <?php echo e($service->status); ?></p>
                        <?php if($service->rejection_reason): ?> <p class="mt-1 text-xs text-rose-600">Motif : <?php echo e($service->rejection_reason); ?></p> <?php endif; ?>
                    </div>
                </div>

                <p class="mt-3 text-sm text-slate-700"><?php echo e(\Illuminate\Support\Str::limit($service->description, 220)); ?></p>

                <form method="POST" action="<?php echo e(route('admin.services.moderate', $service)); ?>" class="mt-4 grid gap-3 sm:grid-cols-3">
                    <?php echo csrf_field(); ?>
                    <div>
                        <label class="mb-1 block text-xs font-semibold">Décision</label>
                        <select name="decision" required class="w-full rounded-lg border-slate-300 text-sm">
                            <option value="approved">Approuver</option>
                            <option value="rejected">Rejeter</option>
                            <option value="suspended">Suspendre</option>
                        </select>
                        <?php $__errorArgs = ['decision'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> <p class="mt-1 text-xs text-rose-600"><?php echo e($message); ?></p> <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                    </div>
                    <div class="sm:col-span-2">
                        <label class="mb-1 block text-xs font-semibold">Motif (rejet ou suspension)</label>
                        <input name="reason" value="<?php echo e(old('reason')); ?>" class="w-full rounded-lg border-slate-300 text-sm">
                        <?php $__errorArgs = ['reason'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> <p class="mt-1 text-xs text-rose-600"><?php echo e($message); ?></p> <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                    </div>
                    <button type="submit" class="rounded-lg bg-indigo-600 px-4 py-2 text-sm font-semibold text-white sm:col-span-3 hover:bg-indigo-700">Appliquer</button>
                </form>
            </article>
        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
            <div class="rounded-2xl border border-dashed border-slate-300 bg-white p-10 text-center text-sm text-slate-600">Aucun service.</div>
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
<?php /**PATH C:\Users\Administrator\Desktop\projet d'integration\resources\views/admin/services/index.blade.php ENDPATH**/ ?>