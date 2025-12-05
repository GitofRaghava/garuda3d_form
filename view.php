<?php
// view.php
include 'config.php';

$query = "SELECT id, name, email, phone, message, created_at FROM contact_form ORDER BY created_at DESC";
$result = mysqli_query($conn, $query);

if (!$result) {
    die("Error fetching records: " . mysqli_error($conn));
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>View Submissions</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <!-- Tailwind CDN -->
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="min-h-screen bg-gray-100 p-4">
    <div class="max-w-5xl mx-auto bg-white shadow-md rounded-lg p-4 md:p-6">
        <h1 class="text-xl font-semibold text-gray-800 mb-4 text-center">
            Contact Form Submissions
        </h1>

        <div class="overflow-x-auto">
            <table class="min-w-full border border-gray-200 text-sm">
                <thead class="bg-gray-50">
                    <tr>
                        <th class="px-3 py-2 border-b border-gray-200 text-left font-medium text-gray-700">ID</th>
                        <th class="px-3 py-2 border-b border-gray-200 text-left font-medium text-gray-700">Created At</th>
                        <th class="px-3 py-2 border-b border-gray-200 text-left font-medium text-gray-700">Name</th>
                        <th class="px-3 py-2 border-b border-gray-200 text-left font-medium text-gray-700">Email</th>
                        <th class="px-3 py-2 border-b border-gray-200 text-left font-medium text-gray-700">Phone</th>
                        <th class="px-3 py-2 border-b border-gray-200 text-left font-medium text-gray-700">Message</th>
                    </tr>
                </thead>
                <tbody>
                <?php if (mysqli_num_rows($result) > 0): ?>
                    <?php while ($row = mysqli_fetch_assoc($result)): ?>
                        <tr class="odd:bg-white even:bg-gray-50">
                            <td class="px-3 py-2 border-b border-gray-200">
                                <?php echo htmlspecialchars($row['id']); ?>
                            </td>
                            <td class="px-3 py-2 border-b border-gray-200 whitespace-nowrap">
                                <?php echo htmlspecialchars($row['created_at']); ?>
                            </td>
                            <td class="px-3 py-2 border-b border-gray-200">
                                <?php echo htmlspecialchars($row['name']); ?>
                            </td>
                            <td class="px-3 py-2 border-b border-gray-200">
                                <?php echo htmlspecialchars($row['email']); ?>
                            </td>
                            <td class="px-3 py-2 border-b border-gray-200">
                                <?php echo htmlspecialchars($row['phone']); ?>
                            </td>
                            <td class="px-3 py-2 border-b border-gray-200">
                                <?php echo nl2br(htmlspecialchars($row['message'])); ?>
                            </td>
                        </tr>
                    <?php endwhile; ?>
                <?php else: ?>
                    <tr>
                        <td colspan="6" class="px-3 py-4 text-center text-gray-500">
                            No submissions found.
                        </td>
                    </tr>
                <?php endif; ?>
                </tbody>
            </table>
        </div>

        <div class="mt-4 text-center">
            <a href="index.php" class="text-sm text-blue-600 hover:text-blue-800 underline">
                Back to Form
            </a>
        </div>
    </div>
</body>
</html>
