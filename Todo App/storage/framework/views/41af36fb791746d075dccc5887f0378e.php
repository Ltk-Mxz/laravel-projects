<!DOCTYPE html>
<html>
<head>
    <title>Todo List</title>
</head>
<body>
    <h1>Todo List</h1>

    <form method="POST" action="/tasks">
        <?php echo csrf_field(); ?>
        <input name="title" required>
        <button>Ajouter</button>
    </form>

    <ul>
        <?php $__currentLoopData = $tasks; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $task): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
            <li>
                <form method="POST" action="/tasks/<?php echo e($task->id); ?>/toggle" style="display:inline;">
                    <?php echo csrf_field(); ?> <?php echo method_field('PUT'); ?>
                    <button><?php echo e($task->is_done ? '✅' : '⬜'); ?></button>
                </form>
                <?php echo e($task->title); ?>

                <form method="POST" action="/tasks/<?php echo e($task->id); ?>" style="display:inline;">
                    <?php echo csrf_field(); ?> <?php echo method_field('DELETE'); ?>
                    <button>🗑</button>
                </form>
            </li>
        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
    </ul>
</body>
</html>
<?php /**PATH Z:\Code\Todo App\resources\views/tasks/index.blade.php ENDPATH**/ ?>