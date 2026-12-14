<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Detail Post</title>
    <link rel="stylesheet" type="text/css" href="https://stackpath.bootstrapcdn.com/bootstrap/4.4.1/css/bootstrap.min.css" />
</head>
<body>
    <div class="container mt-4">
        <h1>Detail Post</h1>
        <table class="table table-striped">
            <tbody>
                <tr>
                    <td>ID</td>
                    <td><?php echo htmlspecialchars($result['id'] ?? ''); ?></td>
                </tr>
                <tr>
                    <td>User ID</td>
                    <td><?php echo htmlspecialchars($result['user_id'] ?? ''); ?></td>
                </tr>
                <tr>
                    <td>Title</td>
                    <td><?php echo htmlspecialchars($result['title'] ?? ''); ?></td>
                </tr>
                <tr>
                    <td>Content</td>
                    <td><?php echo htmlspecialchars($result['content'] ?? ''); ?></td>
                </tr>
                <tr>
                    <td>Status</td>
                    <td><?php echo htmlspecialchars($result['status'] ?? ''); ?></td>
                </tr>
                <tr>
                    <td>Created At</td>
                    <td><?php echo htmlspecialchars($result['created_at'] ?? ''); ?></td>
                </tr>
                <tr>
                    <td>Updated At</td>
                    <td><?php echo htmlspecialchars($result['updated_at'] ?? ''); ?></td>
                </tr>
            </tbody>
        </table>
    </div>
</body>
</html>