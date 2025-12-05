<?php
include 'config.php';

$name = $email = $phone = $message = "";
$errors = [];
$successMessage = "";

if($_SERVER["REQUEST_METHOD"]==="POST"){
    $name = trim($_POST["name"]?? "");
    $email = trim($_POST["email"] ?? "");
    $phone = trim($_POST["phone"] ?? "");
    $message = trim($_POST["message"]?? "");

    if($name===""){
        $errors[] = "Name is required";
    }
    if($email===""){
        $errors[] = "Email is required";
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $errors[] = "Please enter a valid Email address";
    }

    if($phone===""){
        $errors[] = "Phone number is required";
    }
    if($message===""){
        $errors[] = "message is requried";
    }

    if(empty($errors)){
        $stmt = mysqli_prepare($conn,"INSERT INTO contact_form (name,email,phone,message) VALUES (?,?,?,?)");

        if($stmt){
            mysqli_stmt_bind_param($stmt,"ssss",$name,$email,$phone,$message);
            $executed = mysqli_stmt_execute($stmt);

            if($executed){
                $to = "phaniraghava31@gmail.com";
                $subject = "New contact form submission";
                $body  = "You have a new contact form submission:\n";
                $body .= "Name: " . $name . "\n";
                $body .= "Email: " . $email . "\n";
                $body .= "Phone: " . $phone . "\n";
                $body .= "Message:\n" . $message . "\n";

                    $headers = "From: noreply@example.com\r\n";
                @mail($to,$subject,$body,$headers);
                 $successMessage = "Thank you! Your message has been submitted.";
                $name = $email = $phone = $message = "";
            }else{
                $errors[] = "Failed to save your message. Please try again";
            }

            mysqli_stmt_close($stmt);
        }else{
            $errors[]= "Something went wrong. Please try again";
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Contact Form - Garuda3D Test</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <!-- Tailwind CDN -->
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="min-h-screen bg-gray-100 flex items-center justify-center p-4">
    <div class="w-full max-w-md bg-white shadow-md rounded-lg p-6">
        <h1 class="text-xl font-semibold text-gray-800 mb-4 text-center">
            Contact Form
        </h1>

        <!-- Messages -->
        <div class="space-y-2 mb-4">
            <?php if (!empty($errors)): ?>
                <?php foreach ($errors as $error): ?>
                    <div class="text-sm rounded-md bg-red-50 text-red-700 border border-red-200 px-3 py-2">
                        <?php echo htmlspecialchars($error); ?>
                    </div>
                <?php endforeach; ?>
            <?php endif; ?>

            <?php if ($successMessage): ?>
                <div class="text-sm rounded-md bg-green-50 text-green-700 border border-green-200 px-3 py-2">
                    <?php echo htmlspecialchars($successMessage); ?>
                </div>
            <?php endif; ?>
        </div>

        <!-- Form -->
        <form method="post" action="" class="space-y-4">
            <div>
                <label for="name" class="block text-sm font-medium text-gray-700 mb-1">
                    Name <span class="text-red-500">*</span>
                </label>
                <input
                    type="text"
                    id="name"
                    name="name"
                    value="<?php echo htmlspecialchars($name); ?>"
                    class="block w-full rounded-md border-gray-300 shadow-sm text-sm px-3 py-2
                           focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500"
                >
            </div>

            <div>
                <label for="email" class="block text-sm font-medium text-gray-700 mb-1">
                    Email <span class="text-red-500">*</span>
                </label>
                <input
                    type="email"
                    id="email"
                    name="email"
                    value="<?php echo htmlspecialchars($email); ?>"
                    class="block w-full rounded-md border-gray-300 shadow-sm text-sm px-3 py-2
                           focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500"
                >
            </div>

            <div>
                <label for="phone" class="block text-sm font-medium text-gray-700 mb-1">
                    Phone Number <span class="text-red-500">*</span>
                </label>
                <input
                    type="text"
                    id="phone"
                    name="phone"
                    value="<?php echo htmlspecialchars($phone); ?>"
                    class="block w-full rounded-md border-gray-300 shadow-sm text-sm px-3 py-2
                           focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500"
                >
            </div>

            <div>
                <label for="message" class="block text-sm font-medium text-gray-700 mb-1">
                    Message <span class="text-red-500">*</span>
                </label>
                <textarea
                    id="message"
                    name="message"
                    rows="4"
                    class="block w-full rounded-md border-gray-300 shadow-sm text-sm px-3 py-2
                           focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500"
                ><?php echo htmlspecialchars($message); ?></textarea>
            </div>

            <button
                type="submit"
                class="w-full inline-flex justify-center items-center rounded-md bg-blue-600
                       text-white text-sm font-medium px-4 py-2 mt-1 hover:bg-blue-700
                       focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-500"
            >
                Submit
            </button>
        </form>

        <div class="mt-4 text-center">
            <a href="view.php" class="text-sm text-blue-600 hover:text-blue-800 underline">
                View Submissions
            </a>
        </div>
    </div>
</body>
</html>


