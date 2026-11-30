<?php if (isset($component)) { $__componentOriginal23a33f287873b564aaf305a1526eada4 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal23a33f287873b564aaf305a1526eada4 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.layout','data' => ['title' => 'Mes devis — ServiceHub']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('layout'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['title' => 'Mes devis — ServiceHub']); ?>
    <div class="mb-8">
        <h1 class="text-3xl font-bold">Mes devis</h1>
        <p class="mt-2 text-sm text-slate-600">Devis envoyés et reçus, avec accès rapide à la demande associée.</p>
    </div>

    <div class="space-y-4">
        <?php $__empty_1 = true; $__currentLoopData = $quotes; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $quote): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
            <article class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm">
                <div class="flex flex-wrap items-start justify-between gap-4">
                    <div>
                        <h2 class="font-semibold"><?php echo e($quote->request->title); ?></h2>
                        <p class="mt-1 text-sm text-slate-600">
                            <?php echo e($quote->supplier->supplierProfile?->business_name ?? $quote->supplier->name); ?>

                            pour <?php echo e($quote->request->client->name); ?>

                        </p>
                    </div>
                    <div class="text-right">
                        <p class="text-lg font-bold text-indigo-700"><?php echo e($quote->priceLabel()); ?></p>
                        <span class="rounded-full bg-slate-100 px-3 py-1 text-xs font-semibold text-slate-700"><?php echo e(ucfirst($quote->status)); ?></span>
                    </div>
                </div>

                <p class="mt-3 line-clamp-2 text-sm text-slate-600"><?php echo e($quote->description); ?></p>

                <div class="mt-4 flex flex-wrap gap-3">
                    <a href="<?php echo e(route('requests.show', $quote->request)); ?>" class="text-sm font-semibold text-indigo-600 hover:underline">Voir la demande →</a>
                    <?php if (app(\Illuminate\Contracts\Auth\Access\Gate::class)->check('accept', $quote)): ?>
                        <form method="POST" action="<?php echo e(route('quotes.accept', $quote)); ?>">
                            <?php echo csrf_field(); ?>
                            <button type="submit" class="text-sm font-semibold text-emerald-600 hover:underline">Accepter</button>
                        </form>
                    <?php endif; ?>
                </div>
            </article>
        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
            <div class="rounded-2xl border border-dashed border-slate-300 bg-white p-10 text-center text-sm text-slate-600">
                Aucun devis pour le moment.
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
<?php /**PATH C:\Users\Administrator\Desktop\projet d'integration\resources\views/quotes/index.blade.php ENDPATH**/ ?>