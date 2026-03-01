<?php $__env->startSection('title', 'Monitor Dashboard - MedTransparency'); ?>

<?php $__env->startSection('content'); ?>
<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
    <!-- Dashboard Header -->
    <div class="mb-8">
        <h1 class="text-3xl font-bold text-gray-900">Monitor Dashboard</h1>
        <p class="text-gray-600 mt-1">Manage hospitals, doctors, reviews, and users</p>
    </div>

    <!-- Stats Grid -->
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-5 gap-6 mb-8">
        <div class="bg-white rounded-lg shadow-sm border border-gray-200 p-6">
            <div class="flex items-center">
                <div class="bg-blue-100 rounded-full p-3 mr-4">
                    <i class="fas fa-hospital text-blue-600 text-xl"></i>
                </div>
                <div>
                    <p class="text-sm text-gray-500">Hospitals</p>
                    <p class="text-2xl font-bold text-gray-900"><?php echo e($stats['total_hospitals']); ?></p>
                </div>
            </div>
        </div>

        <div class="bg-white rounded-lg shadow-sm border border-gray-200 p-6">
            <div class="flex items-center">
                <div class="bg-green-100 rounded-full p-3 mr-4">
                    <i class="fas fa-user-md text-green-600 text-xl"></i>
                </div>
                <div>
                    <p class="text-sm text-gray-500">Doctors</p>
                    <p class="text-2xl font-bold text-gray-900"><?php echo e($stats['total_doctors']); ?></p>
                </div>
            </div>
        </div>

        <div class="bg-white rounded-lg shadow-sm border border-gray-200 p-6">
            <div class="flex items-center">
                <div class="bg-yellow-100 rounded-full p-3 mr-4">
                    <i class="fas fa-comments text-yellow-600 text-xl"></i>
                </div>
                <div>
                    <p class="text-sm text-gray-500">Reviews</p>
                    <p class="text-2xl font-bold text-gray-900"><?php echo e($stats['total_reviews']); ?></p>
                </div>
            </div>
        </div>

        <div class="bg-white rounded-lg shadow-sm border border-gray-200 p-6">
            <div class="flex items-center">
                <div class="bg-purple-100 rounded-full p-3 mr-4">
                    <i class="fas fa-users text-purple-600 text-xl"></i>
                </div>
                <div>
                    <p class="text-sm text-gray-500">Users</p>
                    <p class="text-2xl font-bold text-gray-900"><?php echo e($stats['total_users']); ?></p>
                </div>
            </div>
        </div>

        <div class="bg-white rounded-lg shadow-sm border border-gray-200 p-6">
            <div class="flex items-center">
                <div class="bg-red-100 rounded-full p-3 mr-4">
                    <i class="fas fa-file-alt text-red-600 text-xl"></i>
                </div>
                <div>
                    <p class="text-sm text-gray-500">Pending Docs</p>
                    <p class="text-2xl font-bold text-gray-900"><?php echo e($stats['pending_documents']); ?></p>
                </div>
            </div>
        </div>
    </div>

    <!-- Quick Actions -->
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6">
        <a href="<?php echo e(route('monitor.hospitals')); ?>" class="bg-white rounded-lg shadow-sm border border-gray-200 p-6 hover:shadow-md transition">
            <div class="flex items-center justify-between">
                <div>
                    <h3 class="font-semibold text-gray-900">Manage Hospitals</h3>
                    <p class="text-sm text-gray-500 mt-1">Add, edit, or remove hospitals</p>
                </div>
                <div class="bg-blue-100 rounded-full p-3">
                    <i class="fas fa-hospital text-blue-600 text-xl"></i>
                </div>
            </div>
        </a>

        <a href="<?php echo e(route('monitor.doctors')); ?>" class="bg-white rounded-lg shadow-sm border border-gray-200 p-6 hover:shadow-md transition">
            <div class="flex items-center justify-between">
                <div>
                    <h3 class="font-semibold text-gray-900">Manage Doctors</h3>
                    <p class="text-sm text-gray-500 mt-1">Add, edit, or remove doctors</p>
                </div>
                <div class="bg-green-100 rounded-full p-3">
                    <i class="fas fa-user-md text-green-600 text-xl"></i>
                </div>
            </div>
        </a>

        <a href="<?php echo e(route('monitor.reviews')); ?>" class="bg-white rounded-lg shadow-sm border border-gray-200 p-6 hover:shadow-md transition">
            <div class="flex items-center justify-between">
                <div>
                    <h3 class="font-semibold text-gray-900">Moderate Reviews</h3>
                    <p class="text-sm text-gray-500 mt-1">View and manage reviews</p>
                </div>
                <div class="bg-yellow-100 rounded-full p-3">
                    <i class="fas fa-comments text-yellow-600 text-xl"></i>
                </div>
            </div>
        </a>

        <a href="<?php echo e(route('monitor.documents')); ?>" class="bg-white rounded-lg shadow-sm border border-gray-200 p-6 hover:shadow-md transition">
            <div class="flex items-center justify-between">
                <div>
                    <h3 class="font-semibold text-gray-900">Documents</h3>
                    <p class="text-sm text-gray-500 mt-1">Approve or reject uploads</p>
                </div>
                <div class="bg-red-100 rounded-full p-3">
                    <i class="fas fa-file-alt text-red-600 text-xl"></i>
                </div>
            </div>
        </a>
    </div>
</div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH D:\flutter-project\medtransparency\resources\views/monitor/dashboard.blade.php ENDPATH**/ ?>