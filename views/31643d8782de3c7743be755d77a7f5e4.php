<?php if (isset($component)) { $__componentOriginal23a33f287873b564aaf305a1526eada4 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal23a33f287873b564aaf305a1526eada4 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.layout','data' => []] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('layout'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes([]); ?>
    <div class="container-fluid">
        <div class="row mt-3">
            <h2 class="text-center">inserisci un tuo articolo:</h2>
        </div>
        <div class="row justify-content-center">
            <div class="col-12 col-md-8">

              <?php if($errors->any()): ?>
                    <div class="alert alert-danger">
                        <ul>
                            <?php $__currentLoopData = $errors->all(); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $error): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                <li><?php echo e($error); ?></li>
                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                        </ul>
                    </div>
                <?php endif; ?>
                <form method="post" action="<?php echo e(route('articleSubmit')); ?>" enctype="multipart/form-data">
                    <?php echo csrf_field(); ?>
        <div class="mb-3">
            <label for="name" class="form-label">nome dell'articolo:</label>
            <input type="text" name="name" class="form-control" id="name" aria-describedby="nameHelp" value="<?php echo e(old('name')); ?>">
        </div>
        <div class="mb-3">
            <label for="price" class="form-label">prezzo:</label>
            <input type="text" name="price" class="form-control" id="price" aria-describedby="priceHelp" value="<?php echo e(old('price')); ?>">
        </div>
        <div class="mb-3">
            <label for="img" class="form-label">inserisci un'immagine:</label>
            <input type="file" name="img" class="form-control" id="img">
        </div>

        <div class="mb-3">
            <label for="description" class="form-label">descrizione dell'articolo:</label>
            <textarea name="description" cols="30" rows="10" class="form-control"><?php echo e(old('description')); ?></textarea>
        <button type="submit" class="btn btn-primary mt-2">inserisci il tuo articolo</button>
        </form>
                    </div>
            </div>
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
<?php endif; ?><?php /**PATH C:\Users\adria\Desktop\laravel_09_Adriana_Ambruosi\resources\views/articleCreate.blade.php ENDPATH**/ ?>