<?php $__env->startSection('title', 'Hospitals - MedTransparency'); ?>

<?php $__env->startSection('content'); ?>
<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
    <!-- Hero Section -->
    <div class="text-center py-12">
        <h1 class="text-4xl font-bold text-gray-900 mb-4">
            Find Hospitals & Share Reviews
        </h1>
        <p class="text-lg text-gray-600 max-w-2xl mx-auto">
            Search for hospitals, view doctor details, and share your medical experience to help others make informed decisions.
        </p>
    </div>

    <!-- Search Bar -->
    <div class="max-w-2xl mx-auto mb-10">
        <form action="<?php echo e(route('home')); ?>" method="GET" class="relative">
            <input type="text" name="search" placeholder="Search hospitals by name..."
                value="<?php echo e(request('search')); ?>"
                class="w-full px-4 py-3 pl-12 pr-4 border border-gray-300 rounded-lg shadow-sm focus:outline-none focus:ring-2 focus:ring-primary-500 focus:border-primary-500">
            <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                <i class="fas fa-search text-gray-400"></i>
            </div>
            <?php if(request('search')): ?>
                <a href="<?php echo e(route('home')); ?>" class="absolute inset-y-0 right-0 pr-3 flex items-center">
                    <i class="fas fa-times text-gray-400 hover:text-gray-600"></i>
                </a>
            <?php endif; ?>
        </form>
    </div>

    <!-- Results Count -->
    <?php if(request('search')): ?>
        <div class="mb-6 text-gray-600">
            Found <?php echo e($hospitals->total()); ?> hospital(s) matching "<?php echo e(request('search')); ?>"
        </div>
    <?php endif; ?>

    <!-- Hospitals Grid -->
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
        <?php $__empty_1 = true; $__currentLoopData = $hospitals; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $hospital): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
            <div class="bg-white rounded-lg shadow-sm border border-gray-200 hover:shadow-md transition-shadow duration-200">
                <div class="p-6">
                    <div class="flex items-start justify-between mb-4">
                        <div class="flex items-center">
                            <div class="bg-primary-100 rounded-full p-3 mr-3">
                                <i class="fas fa-hospital text-primary-600 text-xl"></i>
                            </div>
                            <div>
                                <h3 class="text-lg font-semibold text-gray-900 line-clamp-1"><?php echo e($hospital->name); ?></h3>
                                <?php if($hospital->is_verified): ?>
                                    <span class="inline-flex items-center text-xs text-green-600">
                                        <i class="fas fa-check-circle mr-1"></i> Verified
                                    </span>
                                <?php endif; ?>
                            </div>
                        </div>
                    </div>

                    <div class="space-y-2 text-sm text-gray-600 mb-4">
                        <div class="flex items-center">
                            <i class="fas fa-map-marker-alt w-5 text-gray-400"></i>
                            <span><?php echo e($hospital->area); ?>, <?php echo e($hospital->district); ?></span>
                        </div>
                        <div class="flex items-center">
                            <i class="fas fa-city w-5 text-gray-400"></i>
                            <span><?php echo e($hospital->state); ?></span>
                        </div>
                        <div class="flex items-center">
                            <i class="fas fa-map-pin w-5 text-gray-400"></i>
                            <span>PIN: <?php echo e($hospital->pincode); ?></span>
                        </div>
                    </div>

                    <div class="flex items-center justify-between pt-4 border-t border-gray-100">
                        <div class="flex items-center space-x-4 text-sm text-gray-500">
                            <span class="flex items-center">
                                <i class="fas fa-user-md mr-1"></i>
                                <?php echo e($hospital->doctors_count ?? $hospital->doctors()->count()); ?> Doctors
                            </span>
                            <span class="flex items-center">
                                <i class="fas fa-star mr-1 text-yellow-400"></i>
                                <?php echo e(number_format($hospital->averageRating(), 1)); ?>

                            </span>
                        </div>
                        <a href="<?php echo e(route('hospitals.show', $hospital)); ?>" 
                            class="inline-flex items-center px-4 py-2 bg-primary-600 text-white text-sm font-medium rounded-md hover:bg-primary-700 transition">
                            View Profile
                            <i class="fas fa-arrow-right ml-2 text-xs"></i>
                        </a>
                    </div>
                </div>
            </div>
        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
            <div class="col-span-full text-center py-12">
                <div class="bg-gray-100 rounded-full p-6 inline-block mb-4">
                    <i class="fas fa-hospital text-gray-400 text-4xl"></i>
                </div>
                <h3 class="text-lg font-medium text-gray-900 mb-2">No hospitals found</h3>
                <p class="text-gray-600">Try adjusting your search criteria or check back later.</p>
            </div>
        <?php endif; ?>
    </div>

    <!-- Pagination -->
    <div class="mt-8">
        <?php echo e($hospitals->links()); ?>

    </div>
</div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH D:\flutter-project\medtransparency\resources\views/hospitals/index.blade.php ENDPATH**/ ?>