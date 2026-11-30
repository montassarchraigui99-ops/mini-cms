<?php if (isset($component)) { $__componentOriginal23a33f287873b564aaf305a1526eada4 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal23a33f287873b564aaf305a1526eada4 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.layout','data' => ['title' => 'Messages — ServiceHub']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('layout'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['title' => 'Messages — ServiceHub']); ?>
    <div class="mb-8">
        <h1 class="text-3xl font-bold">Messagerie</h1>
        <p class="mt-2 text-sm text-slate-600">Échangez avec le client ou le fournisseur retenu.</p>
    </div>

    <div class="space-y-4">
        <?php $__empty_1 = true; $__currentLoopData = $conversations; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $conversation): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
            <a href="<?php echo e(route('conversations.show', $conversation)); ?>" class="flex flex-wrap items-center justify-between gap-4 rounded-2xl border border-slate-200 bg-white p-5 shadow-sm transition hover:border-indigo-300">
                <div>
                    <h2 class="font-semibold"><?php echo e($conversation->request?->title ?? 'Demande associée'); ?></h2>
                    <p class="mt-1 text-sm text-slate-600">
                        <?php echo e($conversation->client->name); ?> ↔ <?php echo e($conversation->supplier->name); ?>

                    </p>
                </div>
                <div class="text-right text-sm">
                    <?php if($conversation->latestMessage !== null): ?>
                        <p class="max-w-xs truncate text-slate-600"><?php echo e($conversation->latestMessage->body); ?></p>
                        <p class="mt-1 text-xs text-slate-400"><?php echo e($conversation->latestMessage->created_at->format('d/m/Y H:i')); ?></p>
                    <?php else: ?>
                        <p class="text-slate-500">Aucun message</p>
                    <?php endif; ?>
                </div>
            </a>
        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
            <div class="rounded-2xl border border-dashed border-slate-300 bg-white p-10 text-center text-sm text-slate-600">
                Aucune conversation. Elle est créée lorsqu’un devis est accepté.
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
<?php /**PATH C:\Users\Administrator\Desktop\projet d'integration\resources\views/conversations/index.blade.php ENDPATH**/ ?>