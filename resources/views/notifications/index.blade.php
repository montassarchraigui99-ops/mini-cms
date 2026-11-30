<?php if (isset($component)) { $__componentOriginal23a33f287873b564aaf305a1526eada4 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal23a33f287873b564aaf305a1526eada4 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.layout','data' => ['title' => 'Notifications — ServiceHub']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('layout'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['title' => 'Notifications — ServiceHub']); ?>
    <div class="mb-8 flex flex-wrap items-center justify-between gap-4">
        <div>
            <h1 class="text-3xl font-bold">Notifications</h1>
            <p class="mt-2 text-sm text-slate-600">Actualités liées à vos demandes et devis.</p>
        </div>
        <?php if($notifications->contains(fn ($notification) => $notification->read_at === null)): ?>
            <form method="POST" action="<?php echo e(route('notifications.mark-all')); ?>">
                <?php echo csrf_field(); ?>
                <button type="submit" class="rounded-lg border border-slate-300 px-4 py-2 text-sm font-semibold hover:bg-slate-50">Tout marquer comme lu</button>
            </form>
        <?php endif; ?>
    </div>

    <div class="space-y-3">
        <?php $__empty_1 = true; $__currentLoopData = $notifications; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $notification): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
            <article class="flex flex-wrap items-center justify-between gap-4 rounded-2xl border bg-white p-5 shadow-sm <?php echo e($notification->read_at === null ? 'border-indigo-200' : 'border-slate-200'); ?>">
                <div>
                    <p class="text-sm text-slate-800"><?php echo e($notification->message); ?></p>
                    <p class="mt-1 text-xs text-slate-400"><?php echo e($notification->created_at->format('d/m/Y H:i')); ?></p>
                </div>
                <?php if($notification->read_at === null): ?>
                    <form method="POST" action="<?php echo e(route('notifications.update', $notification)); ?>">
                        <?php echo csrf_field(); ?>
                        <?php echo method_field('PATCH'); ?>
                        <button type="submit" class="text-sm font-semibold text-indigo-600 hover:underline">Marquer comme lu</button>
                    </form>
                <?php else: ?>
                    <span class="text-xs text-slate-400">Lu</span>
                <?php endif; ?>
            </article>
        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
            <div class="rounded-2xl border border-dashed border-slate-300 bg-white p-10 text-center text-sm text-slate-600">
                Aucune notification.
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
<?php /**PATH C:\Users\Administrator\Desktop\projet d'integration\resources\views/notifications/index.blade.php ENDPATH**/ ?>