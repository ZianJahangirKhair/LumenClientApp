<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>List Post</title>
    <link rel="stylesheet" type="text/css" href="https://stackpath.bootstrapcdn.com/bootstrap/4.4.1/css/bootstrap.min.css" />
</head>
<body>
    <div class="container mt-4">
        <h1>List Post</h1>
        <table class="table table-striped">
            <thead class="thead-dark">
                <tr>
                    <th>ID</th>
                    <th>User ID</th>
                    <th>Title</th>
                    <th>Status</th>
                    <th>Content</th>
                    <th>Created At</th>
                    <th>Updated At</th>
                </tr>
            </thead>
            <tbody>
                <?php if (!empty($results) && is_array($results)): ?>
                    <?php foreach ($results as $result): ?>
                        <tr>
                            <td><?php echo htmlspecialchars($result['id'] ?? ''); ?></td>
                            <td><?php echo htmlspecialchars($result['user_id'] ?? ''); ?></td>
                            <td><?php echo htmlspecialchars($result['title'] ?? ''); ?></td>
                            <td><?php echo htmlspecialchars($result['status'] ?? ''); ?></td>
                            <td><?php echo htmlspecialchars($result['content'] ?? ''); ?></td>
                            <td><?php echo htmlspecialchars($result['created_at'] ?? ''); ?></td>
                            <td><?php echo htmlspecialchars($result['updated_at'] ?? ''); ?></td>
                        </tr>
                    <?php endforeach; ?>
                <?php else: ?>
                    <tr>
                        <td colspan="7" class="text-center">Data tidak tersedia</td>
                    </tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</body>
</html>