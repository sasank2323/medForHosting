<?php $__env->startSection('title', 'My Dashboard - MedTransparency'); ?>

<?php $__env->startSection('content'); ?>
<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
    <!-- Dashboard Header -->
    <div class="mb-8">
        <h1 class="text-3xl font-bold text-gray-900">My Dashboard</h1>
        <p class="text-gray-600 mt-1">Welcome back, <?php echo e(auth()->user()->name); ?></p>
    </div>

    <!-- Stats Cards -->
    <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-8">
        <div class="bg-white rounded-lg shadow-sm border border-gray-200 p-6">
            <div class="flex items-center">
                <div class="bg-primary-100 rounded-full p-3 mr-4">
                    <i class="fas fa-comments text-primary-600 text-xl"></i>
                </div>
                <div>
                    <p class="text-sm text-gray-500">Total Reviews</p>
                    <p class="text-2xl font-bold text-gray-900"><?php echo e($reviews->count()); ?></p>
                </div>
            </div>
        </div>

        <div class="bg-white rounded-lg shadow-sm border border-gray-200 p-6">
            <div class="flex items-center">
                <div class="bg-yellow-100 rounded-full p-3 mr-4">
                    <i class="fas fa-star text-yellow-600 text-xl"></i>
                </div>
                <div>
                    <p class="text-sm text-gray-500">Average Rating</p>
                    <p class="text-2xl font-bold text-gray-900">
                        <?php echo e($reviews->count() > 0 ? number_format($reviews->avg('rating'), 1) : '0.0'); ?>

                    </p>
                </div>
            </div>
        </div>

        <div class="bg-white rounded-lg shadow-sm border border-gray-200 p-6">
            <div class="flex items-center">
                <div class="bg-green-100 rounded-full p-3 mr-4">
                    <i class="fas fa-wallet text-green-600 text-xl"></i>
                </div>
                <div>
                    <p class="text-sm text-gray-500">Total Spent</p>
                    <p class="text-2xl font-bold text-gray-900">
                        ₹<?php echo e(number_format($reviews->sum('money_spent'), 2)); ?>

                    </p>
                </div>
            </div>
        </div>
    </div>

    <!-- My Reviews -->
    <div class="bg-white rounded-lg shadow-sm border border-gray-200">
        <div class="p-6 border-b border-gray-100">
            <h2 class="text-lg font-semibold text-gray-900">
                <i class="fas fa-history text-primary-600 mr-2"></i>My Reviews
            </h2>
        </div>

        <?php if($reviews->count() > 0): ?>
            <div class="divide-y divide-gray-100">
                <?php $__currentLoopData = $reviews; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $review): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <div class="p-6 hover:bg-gray-50 transition">
                        <div class="flex items-start justify-between">
                            <div class="flex-1">
                                <div class="flex items-center mb-2">
                                    <a href="<?php echo e(route('hospitals.show', $review->hospital)); ?>" class="font-medium text-primary-600 hover:text-primary-700 mr-3">
                                        <?php echo e($review->hospital->name); ?>

                                    </a>
                                    <span class="text-xs text-gray-500"><?php echo e($review->created_at->format('M d, Y')); ?></span>
                                </div>

                                <div class="flex items-center space-x-4 text-sm mb-3">
                                    <span class="flex items-center text-gray-600">
                                        <i class="fas fa-stethoscope mr-1 text-gray-400"></i>
                                        <?php echo e($review->treatment_type); ?>

                                    </span>
                                    <span class="flex items-center text-gray-600">
                                        <i class="fas fa-rupee-sign mr-1 text-gray-400"></i>
                                        <?php echo e(number_format($review->money_spent, 2)); ?>

                                    </span>
                                    <div class="flex text-yellow-400">
                                        <?php for($i = 1; $i <= 5; $i++): ?>
                                            <?php if($i <= $review->rating): ?>
                                                <i class="fas fa-star text-xs"></i>
                                            <?php else: ?>
                                                <i class="far fa-star text-xs"></i>
                                            <?php endif; ?>
                                        <?php endfor; ?>
                                    </div>
                                </div>

                                <p class="text-gray-700 text-sm line-clamp-2"><?php echo e($review->review_text); ?></p>

                                <?php if($review->medicalDocuments->count() > 0): ?>
                                    <div class="flex flex-wrap gap-2 mt-3">
                                        <?php $__currentLoopData = $review->medicalDocuments; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $document): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                            <span class="inline-flex items-center px-2 py-1 bg-gray-100 text-gray-600 text-xs rounded">
                                                <i class="fas fa-<?php echo e($document->isBill() ? 'file-invoice-dollar' : 'file-prescription'); ?> mr-1"></i>
                                                <?php echo e($document->isBill() ? 'Bill' : 'Prescription'); ?>

                                                <?php if($document->isPending()): ?>
                                                    <span class="ml-1 text-yellow-600">(pending)</span>
                                                <?php endif; ?>
                                            </span>
                                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                                    </div>
                                <?php endif; ?>

                                <?php if($review->thread): ?>
                                    <div class="mt-3">
                                        <a href="<?php echo e(route('reviews.show', $review)); ?>" class="text-sm text-primary-600 hover:text-primary-700">
                                            <i class="fas fa-link mr-1"></i>View Thread (<?php echo e(count($review->getThreadIdsAttribute())); ?> connected)
                                        </a>
                                    </div>
                                <?php endif; ?>
                            </div>

                            <div class="flex items-center space-x-2 ml-4">
                                <a href="<?php echo e(route('reviews.show', $review)); ?>" class="text-gray-400 hover:text-primary-600 p-2">
                                    <i class="fas fa-eye"></i>
                                </a>
                                <form action="<?php echo e(route('reviews.destroy', $review)); ?>" method="POST" class="inline">
                                    <?php echo csrf_field(); ?>
                                    <?php echo method_field('DELETE'); ?>
                                    <button type="submit" class="text-gray-400 hover:text-red-600 p-2" onclick="return confirm('Are you sure you want to delete this review?')">
                                        <i class="fas fa-trash"></i>
                                    </button>
                                </form>
                            </div>
                        </div>
                    </div>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            </div>
        <?php else: ?>
            <div class="p-12 text-center">
                <div class="bg-gray-100 rounded-full p-6 inline-block mb-4">
                    <i class="fas fa-comments text-gray-400 text-4xl"></i>
                </div>
                <h3 class="text-lg font-medium text-gray-900 mb-2">No reviews yet</h3>
                <p class="text-gray-600 mb-4">Start sharing your medical experiences to help others.</p>
                <a href="<?php echo e(route('home')); ?>" class="inline-flex items-center px-4 py-2 bg-primary-600 text-white rounded-lg hover:bg-primary-700 transition">
                    <i class="fas fa-search mr-2"></i> Find Hospitals
                </a>
            </div>
        <?php endif; ?>
    </div>
</div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH D:\flutter-project\medtransparency\resources\views/dashboard/index.blade.php ENDPATH**/ ?>