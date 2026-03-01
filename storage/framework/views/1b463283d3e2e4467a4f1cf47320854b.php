<?php $__env->startSection('title', 'Edit Doctor - MedTransparency'); ?>

<?php $__env->startSection('content'); ?>
<div class="max-w-2xl mx-auto px-4 sm:px-6 lg:px-8">
    <div class="mb-6">
        <a href="<?php echo e(url()->previous()); ?>" class="text-gray-600 hover:text-primary-600 text-sm">
            <i class="fas fa-arrow-left mr-1"></i> Back
        </a>
    </div>

    <div class="bg-white rounded-lg shadow-sm border border-gray-200 p-6">
        <div class="flex items-center mb-6">
            <div class="bg-primary-100 rounded-full p-3 mr-4">
                <i class="fas fa-user-md text-primary-600 text-xl"></i>
            </div>
            <div>
                <h1 class="text-2xl font-bold text-gray-900">Edit Doctor</h1>
                <p class="text-gray-600">Update doctor details</p>
            </div>
        </div>

        <form method="POST" action="<?php echo e(route('monitor.doctors.update', $doctor)); ?>" class="space-y-6">
            <?php echo csrf_field(); ?>
            <?php echo method_field('PUT'); ?>

            <div>
                <label for="hospital_id" class="block text-sm font-medium text-gray-700 mb-1">
                    Hospital <span class="text-red-500">*</span>
                </label>
                <select id="hospital_id" name="hospital_id" required
                    class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-primary-500 focus:border-primary-500">
                    <option value="">Select Hospital</option>
                    <?php $__currentLoopData = $hospitals; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $hospital): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <option value="<?php echo e($hospital->id); ?>" <?php echo e(old('hospital_id', $doctor->hospital_id) == $hospital->id ? 'selected' : ''); ?>>
                            <?php echo e($hospital->name); ?>

                        </option>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                </select>
            </div>

            <div>
                <label for="name" class="block text-sm font-medium text-gray-700 mb-1">
                    Doctor Name <span class="text-red-500">*</span>
                </label>
                <input type="text" id="name" name="name" required
                    class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-primary-500 focus:border-primary-500"
                    value="<?php echo e(old('name', $doctor->name)); ?>">
            </div>

            <div>
                <label for="specialization" class="block text-sm font-medium text-gray-700 mb-1">
                    Specialization <span class="text-red-500">*</span>
                </label>
                <input type="text" id="specialization" name="specialization" required
                    class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-primary-500 focus:border-primary-500"
                    value="<?php echo e(old('specialization', $doctor->specialization)); ?>">
            </div>

            <div>
                <label for="experience" class="block text-sm font-medium text-gray-700 mb-1">
                    Experience (Years) <span class="text-red-500">*</span>
                </label>
                <input type="number" id="experience" name="experience" required min="0"
                    class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-primary-500 focus:border-primary-500"
                    value="<?php echo e(old('experience', $doctor->experience)); ?>">
            </div>

            <div class="flex justify-end space-x-4 pt-4 border-t border-gray-100">
                <a href="<?php echo e(url()->previous()); ?>" class="px-4 py-2 border border-gray-300 text-gray-700 rounded-lg hover:bg-gray-50 transition">
                    Cancel
                </a>
                <button type="submit" class="px-4 py-2 bg-primary-600 text-white rounded-lg hover:bg-primary-700 transition">
                    <i class="fas fa-save mr-2"></i> Update Doctor
                </button>
            </div>
        </form>
    </div>
</div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH D:\flutter-project\medtransparency\resources\views/doctors/edit.blade.php ENDPATH**/ ?>