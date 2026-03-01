<?php $__env->startSection('title', 'Add Review - MedTransparency'); ?>

<?php $__env->startSection('content'); ?>
<div class="max-w-3xl mx-auto px-4 sm:px-6 lg:px-8">
    <div class="mb-6">
        <a href="<?php echo e(url()->previous()); ?>" class="text-gray-600 hover:text-primary-600 text-sm">
            <i class="fas fa-arrow-left mr-1"></i> Back
        </a>
    </div>

    <div class="bg-white rounded-lg shadow-sm border border-gray-200 p-6">
        <div class="flex items-center mb-6">
            <div class="bg-primary-100 rounded-full p-3 mr-4">
                <i class="fas fa-star text-primary-600 text-xl"></i>
            </div>
            <div>
                <h1 class="text-2xl font-bold text-gray-900">Share Your Experience</h1>
                <p class="text-gray-600">Help others by sharing your medical journey</p>
            </div>
        </div>

        <form method="POST" action="<?php echo e(route('reviews.store')); ?>" enctype="multipart/form-data" class="space-y-6">
            <?php echo csrf_field(); ?>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <div>
                    <label for="hospital_id" class="block text-sm font-medium text-gray-700 mb-1">
                        Hospital <span class="text-red-500">*</span>
                    </label>
                    <select id="hospital_id" name="hospital_id" required
                        class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-primary-500 focus:border-primary-500">
                        <option value="">Select Hospital</option>
                        <?php $__currentLoopData = $hospitals; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $hospital): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                            <option value="<?php echo e($hospital->id); ?>" <?php echo e(old('hospital_id', request('hospital_id')) == $hospital->id ? 'selected' : ''); ?>>
                                <?php echo e($hospital->name); ?>

                            </option>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                    </select>
                </div>

                <div>
                    <label for="doctor_id" class="block text-sm font-medium text-gray-700 mb-1">
                        Doctor (Optional)
                    </label>
                    <select id="doctor_id" name="doctor_id"
                        class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-primary-500 focus:border-primary-500">
                        <option value="">Select Doctor</option>
                    </select>
                </div>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <div>
                    <label for="treatment_type" class="block text-sm font-medium text-gray-700 mb-1">
                        Treatment Type <span class="text-red-500">*</span>
                    </label>
                    <input type="text" id="treatment_type" name="treatment_type" required
                        class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-primary-500 focus:border-primary-500"
                        value="<?php echo e(old('treatment_type')); ?>"
                        placeholder="e.g., General Checkup, Surgery">
                </div>

                <div>
                    <label for="money_spent" class="block text-sm font-medium text-gray-700 mb-1">
                        Total Cost (₹) <span class="text-red-500">*</span>
                    </label>
                    <input type="number" id="money_spent" name="money_spent" required min="0" step="0.01"
                        class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-primary-500 focus:border-primary-500"
                        value="<?php echo e(old('money_spent')); ?>"
                        placeholder="Enter amount spent">
                </div>
            </div>

            <div>
                <label for="medicines_text" class="block text-sm font-medium text-gray-700 mb-1">
                    Medicines Prescribed
                </label>
                <textarea id="medicines_text" name="medicines_text" rows="2"
                    class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-primary-500 focus:border-primary-500"
                    placeholder="List medicines prescribed (optional)"><?php echo e(old('medicines_text')); ?></textarea>
            </div>

            <div>
                <label for="review_text" class="block text-sm font-medium text-gray-700 mb-1">
                    Your Review <span class="text-red-500">*</span>
                </label>
                <textarea id="review_text" name="review_text" rows="4" required minlength="10"
                    class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-primary-500 focus:border-primary-500"
                    placeholder="Share your experience with this hospital..."><?php echo e(old('review_text')); ?></textarea>
            </div>

            <div>
                <label class="block text-sm font-medium text-gray-700 mb-2">
                    Rating <span class="text-red-500">*</span>
                </label>
                <div class="flex items-center space-x-2" id="star-rating">
                    <?php for($i = 1; $i <= 5; $i++): ?>
                        <button type="button" data-rating="<?php echo e($i); ?>" class="star-btn text-2xl text-gray-300 hover:text-yellow-400 transition">
                            <i class="fas fa-star"></i>
                        </button>
                    <?php endfor; ?>
                </div>
                <input type="hidden" name="rating" id="rating" value="<?php echo e(old('rating', 0)); ?>" required>
            </div>

            <div>
                <label for="thread" class="block text-sm font-medium text-gray-700 mb-1">
                    Thread IDs (Optional)
                </label>
                <input type="text" id="thread" name="thread"
                    class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-primary-500 focus:border-primary-500"
                    value="<?php echo e(old('thread')); ?>"
                    placeholder="e.g., 1,2,3 (comma-separated review IDs)">
                <p class="text-xs text-gray-500 mt-1">Connect past reviews by entering their IDs separated by commas</p>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <div>
                    <label for="bills" class="block text-sm font-medium text-gray-700 mb-1">
                        Upload Bills
                    </label>
                    <input type="file" id="bills" name="bills[]" multiple accept=".jpg,.jpeg,.png,.pdf"
                        class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-primary-500 focus:border-primary-500">
                    <p class="text-xs text-gray-500 mt-1">Max 5MB per file (JPG, PNG, PDF)</p>
                </div>

                <div>
                    <label for="prescriptions" class="block text-sm font-medium text-gray-700 mb-1">
                        Upload Prescriptions
                    </label>
                    <input type="file" id="prescriptions" name="prescriptions[]" multiple accept=".jpg,.jpeg,.png,.pdf"
                        class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-primary-500 focus:border-primary-500">
                    <p class="text-xs text-gray-500 mt-1">Max 5MB per file (JPG, PNG, PDF)</p>
                </div>
            </div>

            <div class="flex justify-end space-x-4 pt-4 border-t border-gray-100">
                <a href="<?php echo e(url()->previous()); ?>" class="px-4 py-2 border border-gray-300 text-gray-700 rounded-lg hover:bg-gray-50 transition">
                    Cancel
                </a>
                <button type="submit" class="px-4 py-2 bg-primary-600 text-white rounded-lg hover:bg-primary-700 transition">
                    <i class="fas fa-paper-plane mr-2"></i> Submit Review
                </button>
            </div>
        </form>
    </div>
</div>

<?php $__env->startPush('scripts'); ?>
<script>
    // Star rating functionality
    document.querySelectorAll('.star-btn').forEach(btn => {
        btn.addEventListener('click', function() {
            const rating = this.dataset.rating;
            document.getElementById('rating').value = rating;
            
            document.querySelectorAll('.star-btn').forEach((star, index) => {
                if (index < rating) {
                    star.classList.remove('text-gray-300');
                    star.classList.add('text-yellow-400');
                } else {
                    star.classList.remove('text-yellow-400');
                    star.classList.add('text-gray-300');
                }
            });
        });
    });

    // Load doctors when hospital is selected
    document.getElementById('hospital_id').addEventListener('change', function() {
        const hospitalId = this.value;
        const doctorSelect = document.getElementById('doctor_id');
        
        doctorSelect.innerHTML = '<option value="">Select Doctor</option>';
        
        if (hospitalId) {
            fetch(`/api/hospitals/${hospitalId}/doctors`)
                .then(response => response.json())
                .then(doctors => {
                    doctors.forEach(doctor => {
                        const option = document.createElement('option');
                        option.value = doctor.id;
                        option.textContent = `${doctor.name} - ${doctor.specialization}`;
                        doctorSelect.appendChild(option);
                    });
                });
        }
    });

    // Trigger change if hospital is pre-selected
    if (document.getElementById('hospital_id').value) {
        document.getElementById('hospital_id').dispatchEvent(new Event('change'));
    }
</script>
<?php $__env->stopPush(); ?>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH D:\flutter-project\medtransparency\resources\views/reviews/create.blade.php ENDPATH**/ ?>