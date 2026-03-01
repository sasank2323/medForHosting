<?php $__env->startSection('title', $hospital->name . ' - MedTransparency'); ?>

<?php $__env->startSection('content'); ?>
<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
    <!-- Breadcrumb -->
    <nav class="mb-6">
        <ol class="flex items-center space-x-2 text-sm text-gray-500">
            <li><a href="<?php echo e(route('home')); ?>" class="hover:text-primary-600">Hospitals</a></li>
            <li><i class="fas fa-chevron-right text-xs"></i></li>
            <li class="text-gray-900 font-medium"><?php echo e($hospital->name); ?></li>
        </ol>
    </nav>

    <!-- Hospital Header -->
    <div class="bg-white rounded-lg shadow-sm border border-gray-200 p-6 mb-6">
        <div class="flex flex-col md:flex-row md:items-start md:justify-between">
            <div class="flex items-start">
                <div class="bg-primary-100 rounded-full p-4 mr-4">
                    <i class="fas fa-hospital text-primary-600 text-3xl"></i>
                </div>
                <div>
                    <div class="flex items-center mb-2">
                        <h1 class="text-2xl font-bold text-gray-900 mr-3"><?php echo e($hospital->name); ?></h1>
                        <?php if($hospital->is_verified): ?>
                            <span class="inline-flex items-center px-2 py-1 bg-green-100 text-green-700 text-xs font-medium rounded-full">
                                <i class="fas fa-check-circle mr-1"></i> Verified
                            </span>
                        <?php endif; ?>
                    </div>
                    <div class="space-y-1 text-gray-600">
                        <p><i class="fas fa-map-marker-alt w-5 text-gray-400"></i> <?php echo e($hospital->address); ?></p>
                        <p><i class="fas fa-city w-5 text-gray-400"></i> <?php echo e($hospital->area); ?>, <?php echo e($hospital->district); ?>, <?php echo e($hospital->state); ?></p>
                        <p><i class="fas fa-map-pin w-5 text-gray-400"></i> PIN: <?php echo e($hospital->pincode); ?></p>
                    </div>
                </div>
            </div>

            <!-- Rating Summary -->
            <div class="mt-4 md:mt-0 text-center md:text-right">
                <div class="flex items-center justify-center md:justify-end mb-2">
                    <div class="flex items-center bg-yellow-50 px-3 py-2 rounded-lg">
                        <span class="text-3xl font-bold text-yellow-500 mr-2"><?php echo e(number_format($averageRating, 1)); ?></span>
                        <div class="flex text-yellow-400">
                            <?php for($i = 1; $i <= 5; $i++): ?>
                                <?php if($i <= round($averageRating)): ?>
                                    <i class="fas fa-star"></i>
                                <?php else: ?>
                                    <i class="far fa-star"></i>
                                <?php endif; ?>
                            <?php endfor; ?>
                        </div>
                    </div>
                </div>
                <p class="text-gray-500 text-sm"><?php echo e($totalReviews); ?> review<?php echo e($totalReviews !== 1 ? 's' : ''); ?></p>
                
                <?php if(auth()->guard()->check()): ?>
                    <?php if(auth()->user()->isPatient()): ?>
                        <a href="<?php echo e(route('reviews.create', ['hospital_id' => $hospital->id])); ?>" 
                            class="mt-3 inline-flex items-center px-4 py-2 bg-primary-600 text-white text-sm font-medium rounded-md hover:bg-primary-700 transition">
                            <i class="fas fa-plus mr-2"></i> Add Review
                        </a>
                    <?php endif; ?>
                <?php else: ?>
                    <a href="<?php echo e(route('login')); ?>" 
                        class="mt-3 inline-flex items-center px-4 py-2 bg-gray-600 text-white text-sm font-medium rounded-md hover:bg-gray-700 transition">
                        <i class="fas fa-sign-in-alt mr-2"></i> Login to Review
                    </a>
                <?php endif; ?>
            </div>
        </div>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        <!-- Left Column: Doctors -->
        <div class="lg:col-span-1">
            <div class="bg-white rounded-lg shadow-sm border border-gray-200 p-6">
                <div class="flex items-center justify-between mb-4">
                    <h2 class="text-lg font-semibold text-gray-900">
                        <i class="fas fa-user-md text-primary-600 mr-2"></i>Doctors
                    </h2>
                    <?php if(auth()->guard()->check()): ?>
                        <?php if(auth()->user()->isMonitor()): ?>
                            <a href="<?php echo e(route('monitor.doctors.create', ['hospital_id' => $hospital->id])); ?>" 
                                class="text-sm text-primary-600 hover:text-primary-700">
                                <i class="fas fa-plus"></i> Add
                            </a>
                        <?php endif; ?>
                    <?php endif; ?>
                </div>

                <?php if($hospital->doctors->count() > 0): ?>
                    <div class="space-y-4">
                        <?php $__currentLoopData = $hospital->doctors; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $doctor): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                            <div class="border border-gray-100 rounded-lg p-4 hover:bg-gray-50 transition">
                                <div class="flex items-start">
                                    <div class="bg-gray-100 rounded-full p-2 mr-3">
                                        <i class="fas fa-user-md text-gray-500"></i>
                                    </div>
                                    <div class="flex-1">
                                        <h3 class="font-medium text-gray-900"><?php echo e($doctor->name); ?></h3>
                                        <p class="text-sm text-gray-600"><?php echo e($doctor->specialization); ?></p>
                                        <p class="text-xs text-gray-500 mt-1">
                                            <i class="fas fa-briefcase mr-1"></i> <?php echo e($doctor->experience); ?> years experience
                                        </p>
                                    </div>
                                    <?php if(auth()->guard()->check()): ?>
                                        <?php if(auth()->user()->isMonitor()): ?>
                                            <div class="flex space-x-2">
                                                <a href="<?php echo e(route('monitor.doctors.edit', $doctor)); ?>" class="text-gray-400 hover:text-primary-600">
                                                    <i class="fas fa-edit"></i>
                                                </a>
                                                <form action="<?php echo e(route('monitor.doctors.destroy', $doctor)); ?>" method="POST" class="inline">
                                                    <?php echo csrf_field(); ?>
                                                    <?php echo method_field('DELETE'); ?>
                                                    <button type="submit" class="text-gray-400 hover:text-red-600" onclick="return confirm('Are you sure?')">
                                                        <i class="fas fa-trash"></i>
                                                    </button>
                                                </form>
                                            </div>
                                        <?php endif; ?>
                                    <?php endif; ?>
                                </div>
                            </div>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                    </div>
                <?php else: ?>
                    <div class="text-center py-8 text-gray-500">
                        <i class="fas fa-user-md text-4xl mb-3 text-gray-300"></i>
                        <p>No doctors listed yet.</p>
                    </div>
                <?php endif; ?>
            </div>
        </div>

        <!-- Right Column: Reviews -->
        <div class="lg:col-span-2">
            <div class="bg-white rounded-lg shadow-sm border border-gray-200 p-6">
                <h2 class="text-lg font-semibold text-gray-900 mb-4">
                    <i class="fas fa-comments text-primary-600 mr-2"></i>Patient Reviews
                </h2>

                <?php if($hospital->reviews->count() > 0): ?>
                    <div class="space-y-6">
                        <?php $__currentLoopData = $hospital->reviews; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $review): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                            <div class="border-b border-gray-100 pb-6 last:border-0 last:pb-0">
                                <div class="flex items-start justify-between mb-3">
                                    <div class="flex items-center">
                                        <div class="bg-gray-100 rounded-full p-2 mr-3">
                                            <i class="fas fa-user text-gray-500"></i>
                                        </div>
                                        <div>
                                            <p class="font-medium text-gray-900"><?php echo e($review->user->name); ?></p>
                                            <p class="text-xs text-gray-500"><?php echo e($review->created_at->format('M d, Y')); ?></p>
                                        </div>
                                    </div>
                                    <div class="flex text-yellow-400 text-sm">
                                        <?php for($i = 1; $i <= 5; $i++): ?>
                                            <?php if($i <= $review->rating): ?>
                                                <i class="fas fa-star"></i>
                                            <?php else: ?>
                                                <i class="far fa-star"></i>
                                            <?php endif; ?>
                                        <?php endfor; ?>
                                    </div>
                                </div>

                                <div class="ml-11">
                                    <div class="grid grid-cols-2 gap-4 mb-3 text-sm">
                                        <div>
                                            <span class="text-gray-500">Treatment:</span>
                                            <span class="text-gray-900 font-medium"><?php echo e($review->treatment_type); ?></span>
                                        </div>
                                        <div>
                                            <span class="text-gray-500">Cost:</span>
                                            <span class="text-gray-900 font-medium">₹<?php echo e(number_format($review->money_spent, 2)); ?></span>
                                        </div>
                                    </div>

                                    <?php if($review->medicines_text): ?>
                                        <div class="mb-3 text-sm">
                                            <span class="text-gray-500">Medicines:</span>
                                            <p class="text-gray-700 mt-1"><?php echo e($review->medicines_text); ?></p>
                                        </div>
                                    <?php endif; ?>

                                    <p class="text-gray-700 mb-3"><?php echo e($review->review_text); ?></p>

                                    <?php if($review->medicalDocuments->count() > 0): ?>
                                        <div class="flex flex-wrap gap-2 mb-3">
                                            <?php $__currentLoopData = $review->medicalDocuments; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $document): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                                <?php if($document->isApproved()): ?>
                                                    <a href="<?php echo e($document->file_url); ?>" target="_blank"
                                                        class="inline-flex items-center px-3 py-1 bg-gray-100 text-gray-700 text-xs rounded-full hover:bg-gray-200 transition">
                                                        <i class="fas fa-<?php echo e($document->isBill() ? 'file-invoice-dollar' : 'file-prescription'); ?> mr-1"></i>
                                                        <?php echo e($document->isBill() ? 'Bill' : 'Prescription'); ?>

                                                    </a>
                                                <?php endif; ?>
                                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                                        </div>
                                    <?php endif; ?>

                                    <?php if($review->thread): ?>
                                        <a href="<?php echo e(route('reviews.show', $review)); ?>" class="text-sm text-primary-600 hover:text-primary-700">
                                            <i class="fas fa-link mr-1"></i> View Thread
                                        </a>
                                    <?php endif; ?>
                                </div>
                            </div>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                    </div>
                <?php else: ?>
                    <div class="text-center py-12 text-gray-500">
                        <i class="fas fa-comments text-4xl mb-3 text-gray-300"></i>
                        <p>No reviews yet. Be the first to share your experience!</p>
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </div>
</div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH D:\flutter-project\medtransparency\resources\views/hospitals/show.blade.php ENDPATH**/ ?>