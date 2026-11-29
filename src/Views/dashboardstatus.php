<?php
$status = $_GET['status'] ?? '';
$statusMessages = [
    'success' => ['success', 'Book Added!', 'The book has been successfully added to the library.'],
    'error' => ['error', 'Failed!', 'Something went wrong. Please try again.'],
    'empty' => ['warning', 'Missing Fields', 'Please fill in all required fields.'],
    'duplicate' => ['warning', 'Duplicate ISBN!', 'A book with this ISBN already exists in the library.'],
    'user_success' => ['success', 'User Registered!', 'The new user has been added successfully.'],
    'user_error' => ['error', 'Failed!', 'Could not add this user. Check the details and try again.'],
    'user_empty' => ['warning', 'Missing Fields', 'Please fill in all required user fields.'],
];
if (isset($statusMessages[$status])):
    [$icon, $title, $text] = $statusMessages[$status];
?>
<script>
    Swal.fire({
        icon: <?= json_encode($icon) ?>,
        title: <?= json_encode($title) ?>,
        text: <?= json_encode($text) ?>,
        confirmButtonColor: '#728C63',
        confirmButtonText: 'OK'
    });
</script>
<?php endif; ?>
