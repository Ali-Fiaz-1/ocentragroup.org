<?php 
session_start(); // Add this at the very top
include('./components/header.php');

use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\SMTP;
use PHPMailer\PHPMailer\Exception;

// Load PHPMailer
require 'PHPMailer-master/PHPMailer/PHPMailer.php';
require 'PHPMailer-master/PHPMailer/SMTP.php';
require 'PHPMailer-master/PHPMailer/Exception.php';

// Initialize variables
$success = null;
$errors = [];

// Generate CSRF token if not exists
if (empty($_SESSION['csrf_token'])) {
    $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Validate CSRF token
    if (!isset($_POST['csrf_token']) || $_POST['csrf_token'] !== $_SESSION['csrf_token']) {
        $errors[] = "Invalid form submission. Please try again.";
    }

    // Rate limiting (1 submission per minute)
    if (isset($_SESSION['last_submit']) && (time() - $_SESSION['last_submit'] < 60)) {
        $errors[] = "Please wait a moment before submitting another message.";
    }

    // Honeypot check
    if (!empty($_POST['website'])) {
        die(); // Silent failure for bots
    }

    // Validate inputs
    $name = trim($_POST["name"] ?? '');
    $email = filter_var($_POST["email"] ?? '', FILTER_SANITIZE_EMAIL);
    $service = $_POST["service"] ?? '';
    $message = trim($_POST["message"] ?? '');

    if (empty($name)) {
        $errors[] = "Name is required.";
    } elseif (strlen($name) > 100) {
        $errors[] = "Name is too long.";
    }

    if (empty($email)) {
        $errors[] = "Email is required.";
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $errors[] = "Invalid email format.";
    }

    if (empty($service)) {
        $errors[] = "Please select a service.";
    }

    if (empty($message)) {
        $errors[] = "Message is required.";
    } elseif (strlen($message) > 2000) {
        $errors[] = "Message is too long.";
    }

    // If no errors, process the form
    if (empty($errors)) {
        $mail = new PHPMailer(true);
        try {
            // Server settings
            $mail->isSMTP();
            $mailCfg = file_exists(__DIR__ . '/mail-config.php') ? require __DIR__ . '/mail-config.php' : require __DIR__ . '/mail-config.example.php';
            $mail->Host       = $mailCfg['host'];
            $mail->SMTPAuth   = true;
            $mail->Username   = $mailCfg['username'];
            $mail->Password   = $mailCfg['password'];
            $mail->SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS;
            $mail->Port       = (int) $mailCfg['port'];

            // Enable debugging (remove in production)
            $mail->SMTPDebug = SMTP::DEBUG_OFF; // Disable debug output // Add this for debugging

            // Recipients
            $mail->setFrom('noreply@ocentragroup.org', 'Ocentra Group Contact Form');
            $mail->addAddress($mailCfg['contact_to'], 'Ocentra Group');
            $mail->addReplyTo($email, $name);

            // Content
            $mail->isHTML(true);
            $mail->Subject = "New Contact Message: $service";
            $mail->Body    = "
                <h2>New Contact Form Submission</h2>
                <p><strong>Name:</strong> " . htmlspecialchars($name) . "</p>
                <p><strong>Email:</strong> " . htmlspecialchars($email) . "</p>
                <p><strong>Service:</strong> " . htmlspecialchars($service) . "</p>
                <p><strong>Message:</strong><br>" . nl2br(htmlspecialchars($message)) . "</p>
                <p><small>Sent from IP: " . $_SERVER['REMOTE_ADDR'] . "</small></p>
            ";
            $mail->AltBody = "Name: $name\nEmail: $email\nService: $service\nMessage:\n$message";

            if ($mail->send()) {
                $success = "Your message has been sent successfully! We'll get back to you soon.";
                $_SESSION['last_submit'] = time();
            } else {
                $errors[] = "Message could not be sent. Please try again later.";
            }
        } catch (Exception $e) {
            $errors[] = "Message could not be sent. Error: " . $e->getMessage();
            // Log the error for debugging
            error_log('Mailer Error: ' . $e->getMessage());
        }
    }
}
?>

<!-- Rest of your HTML remains the same -->

<!-- Rest of your HTML  -->

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <title>Contact Us - Ocentra Group</title>
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <meta name="description" content="Contact Ocentra Group for professional services in renewable energy, IT solutions, visa assistance, and more.">
  <script src="https://cdn.tailwindcss.com"></script>
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>
<body class="min-h-screen flex flex-col">
  <main class="flex-grow bg-gradient-to-br from-gray-200 to-gray-100 flex items-center justify-center px-4 py-8">
    <div class="max-w-2xl w-full bg-white/90 backdrop-blur-md shadow-xl rounded-2xl p-8 md:p-10 border border-gray-200">
      <div class="text-center mb-8">
        <h2 class="text-3xl font-bold text-blue-900 mb-2">Contact Us</h2>
        <p class="text-gray-600">Have questions? We're here to help.</p>
      </div>

      <?php if ($success): ?>
        <div class="mb-6 p-4 bg-green-100 border border-green-400 text-green-700 rounded-lg">
          <i class="fas fa-check-circle mr-2"></i><?= htmlspecialchars($success) ?>
        </div>
      <?php elseif (!empty($errors)): ?>
        <div class="mb-6 p-4 bg-red-100 border border-red-400 text-red-700 rounded-lg">
          <h3 class="font-bold mb-1"><i class="fas fa-exclamation-circle mr-2"></i>Error submitting form:</h3>
          <ul class="list-disc list-inside">
            <?php foreach ($errors as $error): ?>
              <li><?= htmlspecialchars($error) ?></li>
            <?php endforeach; ?>
          </ul>
        </div>
      <?php endif; ?>

      <form action="<?= htmlspecialchars($_SERVER['PHP_SELF']) ?>" method="POST" class="space-y-6">
        <input type="hidden" name="csrf_token" value="<?= $_SESSION['csrf_token'] ?>">
        
        <!-- Honeypot field -->
        <div class="hidden">
          <label for="website">Website</label>
          <input type="text" name="website" id="website">
        </div>

        <!-- Name -->
        <div>
          <label for="name" class="block text-sm font-medium text-gray-700 mb-1">Your Name *</label>
          <input type="text" name="name" id="name" required value="<?= isset($name) ? htmlspecialchars($name) : '' ?>"
            class="w-full px-4 py-3 rounded-lg border border-gray-300 focus:ring-2 focus:ring-blue-400 focus:outline-none transition"
            minlength="2" maxlength="100">
        </div>

        <!-- Email -->
        <div>
          <label for="email" class="block text-sm font-medium text-gray-700 mb-1">Your Email *</label>
          <input type="email" name="email" id="email" required value="<?= isset($email) ? htmlspecialchars($email) : '' ?>"
            class="w-full px-4 py-3 rounded-lg border border-gray-300 focus:ring-2 focus:ring-blue-400 focus:outline-none transition"
            maxlength="100">
        </div>

        <!-- Service -->
        <div>
          <label for="service" class="block text-sm font-medium text-gray-700 mb-1">Query Related To *</label>
          <select name="service" id="service" required
            class="w-full px-4 py-3 rounded-lg border border-gray-300 bg-white focus:ring-2 focus:ring-blue-400 focus:outline-none transition">
            <option value="" disabled selected>Select a Service</option>
            <option value="Renewable Services (Electrical Engineering)" <?= (isset($service) && $service === 'Renewable Services (Electrical Engineering)') ? 'selected' : '' ?>>Renewable Services (Electrical Engineering)</option>
            <option value="Travel and Study Visa" <?= (isset($service) && $service === 'Travel and Study Visa') ? 'selected' : '' ?>>Travel and Study Visa</option>
            <option value="IT Solutions" <?= (isset($service) && $service === 'IT Solutions') ? 'selected' : '' ?>>IT Solutions</option>
            <option value="Professional Trainings" <?= (isset($service) && $service === 'Professional Trainings') ? 'selected' : '' ?>>Professional Trainings</option>
            <option value="Abdullah Traders" <?= (isset($service) && $service === 'Abdullah Traders') ? 'selected' : '' ?>>Abdullah Traders</option>
          </select>
        </div>

        <!-- Message -->
        <div>
          <label for="message" class="block text-sm font-medium text-gray-700 mb-1">Your Message *</label>
          <textarea name="message" id="message" rows="5" required
            class="w-full px-4 py-3 rounded-lg border border-gray-300 focus:ring-2 focus:ring-blue-400 focus:outline-none transition resize-none"
            minlength="10" maxlength="2000"><?= isset($message) ? htmlspecialchars($message) : '' ?></textarea>
        </div>

        <!-- Submit Button -->
        <div>
          <button type="submit"
            class="w-full py-3 px-6 rounded-lg bg-blue-900 text-white font-semibold hover:bg-blue-800 transition-all duration-200 focus:outline-none focus:ring-2 focus:ring-blue-400 focus:ring-offset-2">
            <i class="fas fa-paper-plane mr-2"></i> Send Message
          </button>
        </div>
      </form>

      <!-- Contact Information -->
      <div class="mt-8 pt-6 border-t border-gray-200">
        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
          <div class="flex items-center">
            <div class="bg-blue-100 p-3 rounded-full mr-4">
              <i class="fas fa-phone-alt text-blue-900"></i>
            </div>
            <div>
              <h3 class="font-medium text-gray-700">Call Us</h3>
              <a href="tel:+923084182063" class="text-blue-900 hover:underline">+923084182063</a>
            </div>
          </div>
          <div class="flex items-center">
            <div class="bg-blue-100 p-3 rounded-full mr-4">
              <i class="fas fa-envelope text-blue-900"></i>
            </div>
            <div>
              <h3 class="font-medium text-gray-700">Email Us</h3>
              <a href="mailto:info@ocentragroup.org" class="text-blue-900 hover:underline">info@ocentragroup.org</a>
            </div>
          </div>
        </div>
      </div>
    </div>
  </main>


<!-- Floating Action Buttons Container -->
<div class="fixed bottom-6 right-6 flex flex-col items-end gap-4 z-50">
  
  <!-- Scroll to Top Button -->
  <button onclick="window.scrollTo({ top: 0, behavior: 'smooth' })"
    class="bg-blue-900 text-white w-12 h-12 rounded-full flex items-center justify-center shadow-lg hover:bg-blue-800 transition duration-300"
    aria-label="Scroll to top">
    ↑
  </button>

  <!-- WhatsApp Button -->
  <a href="https://wa.me/923084182063" target="_blank" class="group relative w-12 h-12">
    <!-- Tooltip -->
    <div class="absolute right-full bottom-0 mr-2 bg-green-800 text-white text-xs px-2 py-1 rounded opacity-0 group-hover:opacity-100 transition-opacity duration-200 whitespace-nowrap">
      WhatsApp us
    </div>
    <!-- WhatsApp Logo -->
    <img src="Images/whatsapp-logo.png" alt="WhatsApp" class="w-full h-full transition-transform duration-300 hover:scale-110">
  </a>

</div>
</div>


  <?php include('./components/footer.php'); ?>
</body>
</html>