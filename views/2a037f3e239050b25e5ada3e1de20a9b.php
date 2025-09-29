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
    <?php if(session()->has('emailSent')): ?>
    <div class="alert alert-success">
        <?php echo e(session('emailSent')); ?>

    </div>

    <?php endif; ?>
     <?php if(session()->has('emailError')): ?>
    <div class="alert alert-danger">
        <?php echo e(session('emailError')); ?>

    </div>

    <?php endif; ?>

    <?php if(session()->has('successMessage')): ?>
        <div class="alert alert-success">
            <?php echo e(session('successMessage')); ?>

        </div>
         <?php endif; ?>
    <div class="row justify-content-center align-items-center">
        <div class="col-12 col-md-6 title vh-100 display-5">
            <h1>BENVENUTI</h1>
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
<?php endif; ?><?php /**PATH C:\Users\adria\Desktop\laravel_09_Adriana_Ambruosi\resources\views/welcome.blade.php ENDPATH**/ ?>