<?php if (isset($component)) { $__componentOriginal23a33f287873b564aaf305a1526eada4 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal23a33f287873b564aaf305a1526eada4 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.layout','data' => ['title' => 'Profil fournisseur — ServiceHub']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('layout'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['title' => 'Profil fournisseur — ServiceHub']); ?>
    <div class="space-y-6">
        <div>
            <h1 class="text-2xl font-bold">Mon profil fournisseur</h1>
            <p class="mt-1 text-sm text-slate-600">Catégories, zones d’intervention et réalisations.</p>
        </div>

        <?php if($profile !== null && ! $profile->isPubliclyVisible()): ?>
            <?php if (isset($component)) { $__componentOriginal5194778a3a7b899dcee5619d0610f5cf = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal5194778a3a7b899dcee5619d0610f5cf = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.alert','data' => ['type' => 'warning','title' => 'Profil non publié']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('alert'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['type' => 'warning','title' => 'Profil non publié']); ?>
                Votre profil doit être validé par un administrateur avant que vos services soient visibles publiquement.
             <?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginal5194778a3a7b899dcee5619d0610f5cf)): ?>
<?php $attributes = $__attributesOriginal5194778a3a7b899dcee5619d0610f5cf; ?>
<?php unset($__attributesOriginal5194778a3a7b899dcee5619d0610f5cf); ?>
<?php endif; ?>
<?php if (isset($__componentOriginal5194778a3a7b899dcee5619d0610f5cf)): ?>
<?php $component = $__componentOriginal5194778a3a7b899dcee5619d0610f5cf; ?>
<?php unset($__componentOriginal5194778a3a7b899dcee5619d0610f5cf); ?>
<?php endif; ?>
        <?php endif; ?>

        <form method="POST" action="<?php echo e(route('suppliers.update')); ?>" class="space-y-4 rounded-2xl border border-slate-200 bg-white p-6 shadow-sm">
            <?php echo csrf_field(); ?>
            <?php echo method_field('PATCH'); ?>

            <div class="grid gap-4 sm:grid-cols-2">
                <div>
                    <label for="business_name" class="mb-1 block text-sm font-medium">Nom commercial</label>
                    <input id="business_name" name="business_name" value="<?php echo e(old('business_name', $profile?->business_name)); ?>" required class="w-full rounded-lg border-slate-300">
                    <?php $__errorArgs = ['business_name'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> <p class="mt-1 text-sm text-rose-600"><?php echo e($message); ?></p> <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                </div>
                <div>
                    <label for="phone" class="mb-1 block text-sm font-medium">Téléphone public</label>
                    <input id="phone" name="phone" value="<?php echo e(old('phone', $profile?->phone)); ?>" required class="w-full rounded-lg border-slate-300">
                    <?php $__errorArgs = ['phone'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> <p class="mt-1 text-sm text-rose-600"><?php echo e($message); ?></p> <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                </div>
            </div>

            <div>
                <label for="description" class="mb-1 block text-sm font-medium">Description</label>
                <textarea id="description" name="description" rows="4" required class="w-full rounded-lg border-slate-300"><?php echo e(old('description', $profile?->description)); ?></textarea>
                <?php $__errorArgs = ['description'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> <p class="mt-1 text-sm text-rose-600"><?php echo e($message); ?></p> <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
            </div>

            <fieldset>
                <legend class="mb-2 text-sm font-medium">Catégories</legend>
                <div class="grid gap-2 sm:grid-cols-3">
                    <?php $__currentLoopData = $categories; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $category): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <label class="flex items-center gap-2 text-sm">
                            <input type="checkbox" name="category_ids[]" value="<?php echo e($category->id); ?>" class="rounded border-slate-300"
                                <?php if(in_array($category->id, old('category_ids', $user->supplierCategories->pluck('id')->all()))): echo 'checked'; endif; ?>>
                            <?php echo e($category->name); ?>

                        </label>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                </div>
                <?php $__errorArgs = ['category_ids'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> <p class="mt-1 text-sm text-rose-600"><?php echo e($message); ?></p> <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
            </fieldset>

            <div class="grid gap-4 sm:grid-cols-2">
                <div>
                    <label for="zone" class="mb-1 block text-sm font-medium">Zone principale</label>
                    <input id="zone" name="zone" value="<?php echo e(old('zone', $user->serviceAreas->first()?->zone)); ?>" class="w-full rounded-lg border-slate-300">
                </div>
                <div>
                    <label for="radius_km" class="mb-1 block text-sm font-medium">Rayon (km)</label>
                    <input id="radius_km" name="radius_km" type="number" min="1" max="50" value="<?php echo e(old('radius_km', $user->serviceAreas->first()?->radius_km ?? 20)); ?>" required class="w-full rounded-lg border-slate-300">
                    <?php $__errorArgs = ['radius_km'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> <p class="mt-1 text-sm text-rose-600"><?php echo e($message); ?></p> <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                </div>
            </div>

            <button type="submit" class="rounded-lg bg-indigo-600 px-4 py-2 text-sm font-semibold text-white hover:bg-indigo-700">Enregistrer le profil</button>
        </form>

        <section class="rounded-2xl border border-slate-200 bg-white p-6 shadow-sm">
            <h2 class="text-lg font-semibold">Zones d’intervention</h2>

            <div class="mt-4 space-y-2">
                <?php $__empty_1 = true; $__currentLoopData = $user->serviceAreas; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $area): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                    <div class="flex flex-wrap items-center justify-between gap-3 rounded-xl border border-slate-100 bg-slate-50 p-3 text-sm">
                        <span><?php echo e($area->governorate); ?> <?php if($area->city): ?> · <?php echo e($area->city); ?> <?php endif; ?> <?php if($area->zone): ?> · <?php echo e($area->zone); ?> <?php endif; ?> · <?php echo e($area->radius_km); ?> km</span>
                        <form method="POST" action="<?php echo e(route('suppliers.areas.destroy', $area)); ?>">
                            <?php echo csrf_field(); ?>
                            <?php echo method_field('DELETE'); ?>
                            <button type="submit" class="font-semibold text-rose-600 hover:underline">Supprimer</button>
                        </form>
                    </div>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                    <p class="text-sm text-slate-600">Aucune zone déclarée.</p>
                <?php endif; ?>
            </div>

            <form method="POST" action="<?php echo e(route('suppliers.areas.store')); ?>" class="mt-5 grid gap-3 sm:grid-cols-2">
                <?php echo csrf_field(); ?>
                <div>
                    <label for="governorate" class="mb-1 block text-sm font-medium">Gouvernorat</label>
                    <input id="governorate" name="governorate" value="<?php echo e(old('governorate')); ?>" required class="w-full rounded-lg border-slate-300">
                    <?php $__errorArgs = ['governorate'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> <p class="mt-1 text-sm text-rose-600"><?php echo e($message); ?></p> <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                </div>
                <div>
                    <label for="city" class="mb-1 block text-sm font-medium">Ville</label>
                    <input id="city" name="city" value="<?php echo e(old('city')); ?>" class="w-full rounded-lg border-slate-300">
                </div>
                <div>
                    <label for="zone" class="mb-1 block text-sm font-medium">Zone</label>
                    <input name="zone" value="<?php echo e(old('zone')); ?>" class="w-full rounded-lg border-slate-300">
                </div>
                <div>
                    <label for="area_radius" class="mb-1 block text-sm font-medium">Rayon (km)</label>
                    <input id="area_radius" name="radius_km" type="number" min="1" max="50" value="<?php echo e(old('radius_km', 20)); ?>" required class="w-full rounded-lg border-slate-300">
                    <?php $__errorArgs = ['radius_km'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> <p class="mt-1 text-sm text-rose-600"><?php echo e($message); ?></p> <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                </div>
                <div>
                    <label for="latitude" class="mb-1 block text-sm font-medium">Latitude (privée)</label>
                    <input id="latitude" name="latitude" type="number" step="any" value="<?php echo e(old('latitude')); ?>" class="w-full rounded-lg border-slate-300">
                </div>
                <div>
                    <label for="longitude" class="mb-1 block text-sm font-medium">Longitude (privée)</label>
                    <input id="longitude" name="longitude" type="number" step="any" value="<?php echo e(old('longitude')); ?>" class="w-full rounded-lg border-slate-300">
                    <?php $__errorArgs = ['longitude'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> <p class="mt-1 text-sm text-rose-600"><?php echo e($message); ?></p> <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                </div>
                <button type="submit" class="rounded-lg bg-indigo-600 px-4 py-2 text-sm font-semibold text-white sm:col-span-2 hover:bg-indigo-700">Ajouter la zone</button>
            </form>
        </section>

        <section class="rounded-2xl border border-slate-200 bg-white p-6 shadow-sm">
            <h2 class="text-lg font-semibold">Réalisations</h2>

            <div class="mt-4 grid gap-3 sm:grid-cols-2">
                <?php $__empty_1 = true; $__currentLoopData = $user->portfolioItems; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $item): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                    <div class="flex items-start justify-between gap-3 rounded-xl border border-slate-100 bg-slate-50 p-4">
                        <div>
                            <p class="font-semibold"><?php echo e($item->title); ?></p>
                            <?php if($item->description): ?> <p class="mt-1 text-sm text-slate-600"><?php echo e($item->description); ?></p> <?php endif; ?>
                        </div>
                        <form method="POST" action="<?php echo e(route('suppliers.portfolio.destroy', $item)); ?>">
                            <?php echo csrf_field(); ?>
                            <?php echo method_field('DELETE'); ?>
                            <button type="submit" class="text-sm font-semibold text-rose-600 hover:underline">Supprimer</button>
                        </form>
                    </div>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                    <p class="text-sm text-slate-600">Aucune réalisation ajoutée.</p>
                <?php endif; ?>
            </div>

            <form method="POST" action="<?php echo e(route('suppliers.portfolio.store')); ?>" enctype="multipart/form-data" class="mt-5 space-y-3">
                <?php echo csrf_field(); ?>
                <div>
                    <label for="portfolio_title" class="mb-1 block text-sm font-medium">Titre</label>
                    <input id="portfolio_title" name="title" value="<?php echo e(old('title')); ?>" required class="w-full rounded-lg border-slate-300">
                    <?php $__errorArgs = ['title'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> <p class="mt-1 text-sm text-rose-600"><?php echo e($message); ?></p> <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                </div>
                <div>
                    <label for="portfolio_description" class="mb-1 block text-sm font-medium">Description</label>
                    <textarea id="portfolio_description" name="description" rows="2" class="w-full rounded-lg border-slate-300"><?php echo e(old('description')); ?></textarea>
                </div>
                <div>
                    <label for="portfolio_image" class="mb-1 block text-sm font-medium">Image (facultative)</label>
                    <input id="portfolio_image" name="image" type="file" accept="image/*" class="w-full text-sm">
                </div>
                <button type="submit" class="rounded-lg bg-indigo-600 px-4 py-2 text-sm font-semibold text-white hover:bg-indigo-700">Ajouter la réalisation</button>
            </form>
        </section>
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
<?php /**PATH C:\Users\Administrator\Desktop\projet d'integration\resources\views/suppliers/edit.blade.php ENDPATH**/ ?>