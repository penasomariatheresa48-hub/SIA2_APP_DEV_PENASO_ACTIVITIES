

<?php $__env->startSection('title', 'All Items'); ?>

<?php $__env->startSection('content'); ?>
    <h2>Theresse Food & Beverages</h2>

    <!-- Tabs -->
    <div style="margin-bottom: 20px;">
        <?php $__currentLoopData = $categories; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $cat): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
            <a href="<?php echo e(url('/items?category='.$cat)); ?>"
               style="margin-right:10px;
                      padding:5px 12px;
                      border-radius:5px;
                      background-color: <?php echo e($cat === $category ? '#2d862d' : '#b2d8b2'); ?>;
                      color: #fff;
                      text-decoration:none;">
               <?php echo e($cat); ?>

            </a>
        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
    </div>

    <!-- Items -->
    <?php $__empty_1 = true; $__currentLoopData = $items; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $item): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
        <div class="item-card">
            <h3><a href="<?php echo e(url('/items/'.$item['id'])); ?>"><?php echo e($item['name']); ?></a></h3>
            <p><?php echo e($item['description']); ?></p>
            <p><strong>Category:</strong> <?php echo e($item['category']); ?></p>
            <p><strong>Price:</strong> ₱<?php echo e($item['price']); ?></p>
        </div>
    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
        <p>No items found in this category.</p>
    <?php endif; ?>
<?php $__env->stopSection(); ?>
<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\Users\Jenelyn Wales\MY ACTIVITIES _SIA & APP_DEV_PENASO\SIA\food-beverage-manager\resources\views/items/index.blade.php ENDPATH**/ ?>