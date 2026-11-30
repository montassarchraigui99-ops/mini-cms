<?php if (isset($component)) { $__componentOriginal23a33f287873b564aaf305a1526eada4 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal23a33f287873b564aaf305a1526eada4 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.layout','data' => ['title' => 'Conversation — ServiceHub']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('layout'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['title' => 'Conversation — ServiceHub']); ?>
    <div class="mx-auto max-w-3xl">
        <div class="mb-6 flex flex-wrap items-center justify-between gap-4">
            <div>
                <h1 class="text-2xl font-bold">Conversation</h1>
                <p class="mt-1 text-sm text-slate-600">
                    <?php echo e($conversation->client->name); ?> ↔ <?php echo e($conversation->supplier->name); ?>

                </p>
            </div>
            <?php if($conversation->request): ?>
                <a href="<?php echo e(route('requests.show', $conversation->request)); ?>" class="text-sm font-semibold text-indigo-600 hover:underline">Voir la demande</a>
            <?php endif; ?>
        </div>

        <section class="space-y-3 rounded-2xl border border-slate-200 bg-white p-6 shadow-sm">
            <?php $__empty_1 = true; $__currentLoopData = $conversation->messages; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $message): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                <article class="rounded-xl p-4 <?php echo e($message->sender_id === auth()->id() ? 'ml-auto max-w-[85%] bg-indigo-50' : 'mr-auto max-w-[85%] bg-slate-50'); ?>">
                    <p class="text-xs font-semibold text-slate-500"><?php echo e($message->sender->name); ?> · <?php echo e($message->created_at->format('d/m/Y H:i')); ?></p>
                    <p class="mt-2 whitespace-pre-line text-sm text-slate-800"><?php echo e($message->body); ?></p>
                    <?php if($message->attachment_path): ?>
                        <a href="<?php echo e(\Illuminate\Support\Facades\Storage::url($message->attachment_path)); ?>" class="mt-2 inline-block text-sm font-semibold text-indigo-600 hover:underline">Ouvrir la pièce jointe</a>
                    <?php endif; ?>
                </article>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                <p class="text-sm text-slate-600">Aucun message. Envoyez le premier message ci-dessous.</p>
            <?php endif; ?>
        </section>

        <form method="POST" action="<?php echo e(route('conversations.store', $conversation)); ?>" enctype="multipart/form-data" class="mt-6 space-y-4 rounded-2xl border border-slate-200 bg-white p-6 shadow-sm">
            <?php echo csrf_field(); ?>
            <div>
                <label for="body" class="mb-1 block text-sm font-medium">Votre message</label>
                <textarea id="body" name="body" rows="4" required class="w-full rounded-lg border-slate-300"><?php echo e(old('body')); ?></textarea>
                <?php $__errorArgs = ['body'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> <p class="mt-1 text-sm text-rose-600"><?php echo e($message); ?></p> <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
            </div>
            <div>
                <label for="attachment" class="mb-1 block text-sm font-medium">Pièce jointe (facultative)</label>
                <input id="attachment" name="attachment" type="file" class="w-full text-sm">
                <?php $__errorArgs = ['attachment'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> <p class="mt-1 text-sm text-rose-600"><?php echo e($message); ?></p> <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
            </div>
            <button type="submit" class="rounded-lg bg-indigo-600 px-4 py-2 text-sm font-semibold text-white hover:bg-indigo-700">Envoyer</button>
        </form>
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
<?php /**PATH C:\Users\Administrator\Desktop\projet d'integration\resources\views/conversations/show.blade.php ENDPATH**/ ?>