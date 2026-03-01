<?php $__env->startSection('title', 'Edit Hospital - MedTransparency'); ?>

<?php $__env->startSection('content'); ?>
<div class="max-w-3xl mx-auto px-4 sm:px-6 lg:px-8">
    <div class="mb-6">
        <a href="<?php echo e(route('hospitals.show', $hospital)); ?>" class="text-gray-600 hover:text-primary-600 text-sm">
            <i class="fas fa-arrow-left mr-1"></i> Back to Hospital
        </a>
    </div>

    <div class="bg-white rounded-lg shadow-sm border border-gray-200 p-6">
        <div class="flex items-center mb-6">
            <div class="bg-primary-100 rounded-full p-3 mr-4">
                <i class="fas fa-hospital text-primary-600 text-xl"></i>
            </div>
            <div>
                <h1 class="text-2xl font-bold text-gray-900">Edit Hospital</h1>
                <p class="text-gray-600">Update hospital details</p>
            </div>
        </div>

        <form method="POST" action="<?php echo e(route('monitor.hospitals.update', $hospital)); ?>" class="space-y-6">
            <?php echo csrf_field(); ?>
            <?php echo method_field('PUT'); ?>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <div class="md:col-span-2">
                    <label for="name" class="block text-sm font-medium text-gray-700 mb-1">
                        Hospital Name <span class="text-red-500">*</span>
                    </label>
                    <input type="text" id="name" name="name" required
                        class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-primary-500 focus:border-primary-500"
                        value="<?php echo e(old('name', $hospital->name)); ?>">
                </div>

                <div>
                    <label for="state" class="block text-sm font-medium text-gray-700 mb-1">
                        State <span class="text-red-500">*</span>
                    </label>
                    <input type="text" id="state" name="state" required
                        class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-primary-500 focus:border-primary-500"
                        value="<?php echo e(old('state', $hospital->state)); ?>">
                </div>

                <div>
                    <label for="district" class="block text-sm font-medium text-gray-700 mb-1">
                        District <span class="text-red-500">*</span>
                    </label>
                    <input type="text" id="district" name="district" required
                        class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-primary-500 focus:border-primary-500"
                        value="<?php echo e(old('district', $hospital->district)); ?>">
                </div>

                <div>
                    <label for="area" class="block text-sm font-medium text-gray-700 mb-1">
                        Area <span class="text-red-500">*</span>
                    </label>
                    <input type="text" id="area" name="area" required
                        class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-primary-500 focus:border-primary-500"
                        value="<?php echo e(old('area', $hospital->area)); ?>">
                </div>

                <div>
                    <label for="pincode" class="block text-sm font-medium text-gray-700 mb-1">
                        Pincode <span class="text-red-500">*</span>
                    </label>
                    <input type="text" id="pincode" name="pincode" required
                        class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-primary-500 focus:border-primary-500"
                        value="<?php echo e(old('pincode', $hospital->pincode)); ?>">
                </div>

                <div class="md:col-span-2">
                    <label for="address" class="block text-sm font-medium text-gray-700 mb-1">
                        Full Address <span class="text-red-500">*</span>
                    </label>
                    <textarea id="address" name="address" rows="3" required
                        class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-primary-500 focus:border-primary-500"><?php echo e(old('address', $hospital->address)); ?></textarea>
                </div>

                <div>
                    <label for="latitude" class="block text-sm font-medium text-gray-700 mb-1">
                        Latitude
                    </label>
                    <input type="number" id="latitude" name="latitude" step="any"
                        class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-primary-500 focus:border-primary-500"
                        value="<?php echo e(old('latitude', $hospital->latitude)); ?>">
                </div>

                <div>
                    <label for="longitude" class="block text-sm font-medium text-gray-700 mb-1">
                        Longitude
                    </label>
                    <input type="number" id="longitude" name="longitude" step="any"
                        class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-primary-500 focus:border-primary-500"
                        value="<?php echo e(old('longitude', $hospital->longitude)); ?>">
                </div>

                <div class="md:col-span-2">
                    <label class="flex items-center">
                        <input type="checkbox" name="is_verified" value="1" <?php echo e(old('is_verified', $hospital->is_verified) ? 'checked' : ''); ?>

                            class="h-4 w-4 text-primary-600 focus:ring-primary-500 border-gray-300 rounded">
                        <span class="ml-2 text-sm text-gray-700">Mark as Verified Hospital</span>
                    </label>
                </div>
            </div>

            <div class="flex justify-end space-x-4 pt-4 border-t border-gray-100">
                <a href="<?php echo e(route('hospitals.show', $hospital)); ?>" class="px-4 py-2 border border-gray-300 text-gray-700 rounded-lg hover:bg-gray-50 transition">
                    Cancel
                </a>
                <button type="submit" class="px-4 py-2 bg-primary-600 text-white rounded-lg hover:bg-primary-700 transition">
                    <i class="fas fa-save mr-2"></i> Update Hospital
                </button>
            </div>
        </form>
    </div>
</div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH D:\flutter-project\medtransparency\resources\views/hospitals/edit.blade.php ENDPATH**/ ?>