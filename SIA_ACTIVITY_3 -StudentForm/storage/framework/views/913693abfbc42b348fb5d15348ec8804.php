<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Student Registration System</title>
<script src="https://cdn.tailwindcss.com"></script>
<style>
    body { background: #111; }
    .btn-hover:hover { transform: scale(1.05); transition: 0.3s; }
</style>
</head>
<body class="min-h-screen flex flex-col items-center py-10">

<div class="bg-gradient-to-r from-pink-500 to-black rounded-xl shadow-2xl w-full max-w-6xl p-8">
    <h1 class="text-4xl font-bold text-white text-center mb-6">Student Registration System</h1>

    <!-- Tabs -->
    <div class="flex justify-center space-x-4 mb-8">
        <a href="<?php echo e(route('form.create')); ?>" class="px-6 py-2 rounded-lg font-semibold btn-hover <?php echo e(($activeTab=='register') ? 'bg-black text-pink-500' : 'bg-white text-black hover:bg-pink-300'); ?>">Register</a>
        <a href="<?php echo e(route('form.view')); ?>" class="px-6 py-2 rounded-lg font-semibold btn-hover <?php echo e(($activeTab=='view') ? 'bg-black text-pink-500' : 'bg-white text-black hover:bg-pink-300'); ?>">View Students</a>
        <a href="<?php echo e(route('form.dashboard')); ?>" class="px-6 py-2 rounded-lg font-semibold btn-hover <?php echo e(($activeTab=='dashboard') ? 'bg-black text-pink-500' : 'bg-white text-black hover:bg-pink-300'); ?>">Dashboard</a>
    </div>

    <!-- Success -->
    <?php if(session('success')): ?>
    <div class="bg-green-600 text-white p-3 rounded mb-4 text-center font-semibold">
        <?php echo e(session('success')); ?>

    </div>
    <?php endif; ?>

    <!-- Registration Form -->
    <?php if($activeTab=='register'): ?>
    <form action="<?php echo e(route('form.store')); ?>" method="POST" class="space-y-4">
        <?php echo csrf_field(); ?>
        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
            <div><label class="text-white font-semibold">Full Name</label><input type="text" name="name" value="<?php echo e(old('name')); ?>" class="w-full p-2 rounded text-black"><?php $__errorArgs = ['name'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?><span class="text-yellow-200 text-sm"><?php echo e($message); ?></span><?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?></div>

            <div><label class="text-white font-semibold">Email</label><input type="email" name="email" value="<?php echo e(old('email')); ?>" class="w-full p-2 rounded text-black"><?php $__errorArgs = ['email'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?><span class="text-yellow-200 text-sm"><?php echo e($message); ?></span><?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?></div>

            <div><label class="text-white font-semibold">Age</label><input type="number" name="age" value="<?php echo e(old('age')); ?>" class="w-full p-2 rounded text-black"><?php $__errorArgs = ['age'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?><span class="text-yellow-200 text-sm"><?php echo e($message); ?></span><?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?></div>

            <div><label class="text-white font-semibold">Course</label>
                <select name="course" class="w-full p-2 rounded text-black">
                    <option value="">--Select Course--</option>
                    <option value="Computer Science" <?php echo e(old('course')=='Computer Science'?'selected':''); ?>>Computer Science</option>
                    <option value="Information Technology" <?php echo e(old('course')=='Information Technology'?'selected':''); ?>>Information Technology</option>
                    <option value="Engineering" <?php echo e(old('course')=='Engineering'?'selected':''); ?>>Engineering</option>
                </select>
                <?php $__errorArgs = ['course'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?><span class="text-yellow-200 text-sm"><?php echo e($message); ?></span><?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
            </div>

            <div><label class="text-white font-semibold">Mobile Number</label><input type="text" name="mobile" value="<?php echo e(old('mobile')); ?>" class="w-full p-2 rounded text-black"><?php $__errorArgs = ['mobile'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?><span class="text-yellow-200 text-sm"><?php echo e($message); ?></span><?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?></div>

            <div><label class="text-white font-semibold">Barangay</label><input type="text" name="barangay" value="<?php echo e(old('barangay')); ?>" class="w-full p-2 rounded text-black"><?php $__errorArgs = ['barangay'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?><span class="text-yellow-200 text-sm"><?php echo e($message); ?></span><?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?></div>

            <div><label class="text-white font-semibold">Emergency Contact</label><input type="text" name="emergency_contact" value="<?php echo e(old('emergency_contact')); ?>" class="w-full p-2 rounded text-black"><?php $__errorArgs = ['emergency_contact'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?><span class="text-yellow-200 text-sm"><?php echo e($message); ?></span><?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?></div>

            <div><label class="text-white font-semibold">Gender</label>
                <select name="gender" class="w-full p-2 rounded text-black">
                    <option value="">--Select Gender--</option>
                    <option value="Male" <?php echo e(old('gender')=='Male'?'selected':''); ?>>Male</option>
                    <option value="Female" <?php echo e(old('gender')=='Female'?'selected':''); ?>>Female</option>
                </select>
                <?php $__errorArgs = ['gender'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?><span class="text-yellow-200 text-sm"><?php echo e($message); ?></span><?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
            </div>

            <div><label class="text-white font-semibold">Guardian Name</label><input type="text" name="guardian_name" value="<?php echo e(old('guardian_name')); ?>" class="w-full p-2 rounded text-black"><?php $__errorArgs = ['guardian_name'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?><span class="text-yellow-200 text-sm"><?php echo e($message); ?></span><?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?></div>

            <div><label class="text-white font-semibold">Guardian Contact</label><input type="text" name="guardian_contact" value="<?php echo e(old('guardian_contact')); ?>" class="w-full p-2 rounded text-black"><?php $__errorArgs = ['guardian_contact'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?><span class="text-yellow-200 text-sm"><?php echo e($message); ?></span><?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?></div>
        </div>

        <div><label class="text-white font-semibold">Additional Notes</label><textarea name="notes" rows="3" class="w-full p-2 rounded text-black"><?php echo e(old('notes')); ?></textarea></div>

        <div class="text-center">
            <button type="submit" class="bg-black text-pink-500 px-8 py-2 rounded font-bold hover:bg-white hover:text-pink-500 transition btn-hover">Register</button>
        </div>
    </form>
    <?php endif; ?>

    <!-- View Students -->
    <?php if($activeTab=='view'): ?>
    <div class="overflow-x-auto">
    <table class="w-full text-black bg-white rounded-lg shadow-lg overflow-hidden mt-4">
        <thead class="bg-pink-500 text-white">
            <tr>
                <th class="p-2">Name</th>
                <th>Email</th>
                <th>Age</th>
                <th>Course</th>
                <th>Mobile</th>
                <th>Barangay</th>
            </tr>
        </thead>
        <tbody>
            <?php $__currentLoopData = $students; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $student): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
            <tr class="text-center border-b hover:bg-pink-100">
                <td><?php echo e($student->name); ?></td>
                <td><?php echo e($student->email); ?></td>
                <td><?php echo e($student->age); ?></td>
                <td><?php echo e($student->course); ?></td>
                <td><?php echo e($student->mobile); ?></td>
                <td><?php echo e($student->barangay); ?></td>
            </tr>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
        </tbody>
    </table>
    </div>
    <?php endif; ?>

    <!-- Dashboard -->
    <?php if($activeTab=='dashboard'): ?>
    <div class="grid grid-cols-1 md:grid-cols-2 gap-6 text-white mt-6">
        <div class="bg-pink-500 p-6 rounded-lg shadow-lg text-center hover:scale-105 transition">
            <h2 class="text-2xl font-bold">Total Students</h2>
            <p class="text-4xl mt-2"><?php echo e($total); ?></p>
        </div>
        <div class="bg-pink-500 p-6 rounded-lg shadow-lg text-center hover:scale-105 transition">
            <h2 class="text-2xl font-bold">Average Age</h2>
            <p class="text-4xl mt-2"><?php echo e(round($averageAge,1)); ?></p>
        </div>
    </div>
    <?php endif; ?>
</div>

</body>
</html><?php /**PATH C:\Users\Jenelyn Wales\MY 3 ACTIVITIES _SIA\studentForm\resources\views/student_form.blade.php ENDPATH**/ ?>