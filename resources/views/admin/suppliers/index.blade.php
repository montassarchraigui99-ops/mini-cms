<?php if (isset($component)) { $__componentOriginal23a33f287873b564aaf305a1526eada4 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal23a33f287873b564aaf305a1526eada4 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.layout','data' => ['title' => 'Fournisseurs — Administration ServiceHub']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('layout'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['title' => 'Fournisseurs — Administration ServiceHub']); ?>
    <div class="mb-8">
        <h1 class="text-2xl font-bold">Gestion des fournisseurs</h1>
        <p class="mt-1 text-sm text-slate-600">Valider, suspendre, bannir ou réactiver les comptes fournisseurs.</p>
    </div>

    <div class="space-y-4">
        <?php $__empty_1 = true; $__currentLoopData = $suppliers; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $profile): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
            <article class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm">
                <div class="flex flex-wrap items-start justify-between gap-4">
                    <div>
                        <h2 class="font-semibold"><?php echo e($profile->business_name); ?></h2>
                        <p class="mt-1 text-sm text-slate-600">
                            <?php echo e($profile->user->name); ?> · <?php echo e($profile->user->email); ?> · <?php echo e($profile->user->gouvernorat); ?> / <?php echo e($profile->user->city); ?>

                        </p>
                        <p class="mt-1 text-xs text-slate-500">
                            Vérification : <?php echo e($profile->verification_status); ?> · Compte : <?php echo e($profile->account_status); ?>

                        </p>
                        <?php if($profile->user->supplierCategories->isNotEmpty()): ?>
                            <p class="mt-2 text-xs text-slate-500">Catégories : <?php echo e($profile->user->supplierCategories->pluck('name')->join(', ')); ?></p>
                        <?php endif; ?>
                    </div>
                </div>

                <p class="mt-3 text-sm text-slate-700"><?php echo e(\Illuminate\Support\Str::limit($profile->description, 220)); ?></p>

                <form method="POST" action="<?php echo e(route('admin.suppliers.moderate', $profile->user)); ?>" class="mt-5 grid gap-3 sm:grid-cols-4">
                    <?php echo csrf_field(); ?>
                    <div>
                        <label class="mb-1 block text-xs font-semibold">Décision</label>
                        <select name="decision" required class="w-full rounded-lg border-slate-300 text-sm">
                            <option value="approved">Approuver</option>
                            <option value="rejected">Rejeter</option>
                            <option value="suspended">Suspendre</option>
                            <option value="banned">Bannir</option>
                            <option value="reactivated">Réactiver</option>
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
                        <label class="mb-1 block text-xs font-semibold">Motif</label>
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
                    <div>
                        <label class="mb-1 block text-xs font-semibold">Fin de suspension</label>
                        <input name="end_date" type="date" value="<?php echo e(old('end_date')); ?>" class="w-full rounded-lg border-slate-300 text-sm">
                        <?php $__errorArgs = ['end_date'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> <p class="mt-1 text-xs text-rose-600"><?php echo e($message); ?></p> <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                    </div>
                    <button type="submit" class="rounded-lg bg-indigo-600 px-4 py-2 text-sm font-semibold text-white sm:col-span-4 hover:bg-indigo-700">Appliquer la décision</button>
                </form>

                <form method="POST" action="<?php echo e(route('admin.sanctions.store', $profile->user)); ?>" class="mt-4 grid gap-3 border-t border-slate-100 pt-4 sm:grid-cols-4">
                    <?php echo csrf_field(); ?>
                    <div>
                        <label class="mb-1 block text-xs font-semibold">Sanction</label>
                        <select name="sanction_type" required class="w-full rounded-lg border-slate-300 text-sm">
                            <option value="<?php echo e(\App\Models\SupplierSanction::TYPE_WARNING); ?>">Avertissement</option>
                            <option value="<?php echo e(\App\Models\SupplierSanction::TYPE_SUSPENSION); ?>">Suspension</option>
                            <option value="<?php echo e(\App\Models\SupplierSanction::TYPE_BAN); ?>">Bannissement</option>
                            <option value="<?php echo e(\App\Models\SupplierSanction::TYPE_REACTIVATION); ?>">Réactivation</option>
                        </select>
                    </div>
                    <div class="sm:col-span-2">
                        <label class="mb-1 block text-xs font-semibold">Motif</label>
                        <input name="reason" value="<?php echo e(old('reason')); ?>" required class="w-full rounded-lg border-slate-300 text-sm">
                    </div>
                    <div>
                        <label class="mb-1 block text-xs font-semibold">Date de début</label>
                        <input name="start_date" type="date" value="<?php echo e(old('start_date', today()->toDateString())); ?>" required class="w-full rounded-lg border-slate-300 text-sm">
                    </div>
                    <div>
                        <label class="mb-1 block text-xs font-semibold">Date de fin</label>
                        <input name="end_date" type="date" value="<?php echo e(old('end_date')); ?>" class="w-full rounded-lg border-slate-300 text-sm">
                    </div>
                    <button type="submit" class="rounded-lg border border-rose-300 px-4 py-2 text-sm font-semibold text-rose-700 sm:col-span-4 hover:bg-rose-50">Enregistrer la sanction</button>
                </form>
            </article>
        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
            <div class="rounded-2xl border border-dashed border-slate-300 bg-white p-10 text-center text-sm text-slate-600">Aucun fournisseur.</div>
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
<?php /**PATH C:\Users\Administrator\Desktop\projet d'integration\resources\views/admin/suppliers/index.blade.php ENDPATH**/ ?>