<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Career</title>
  <script src="https://cdn.jsdelivr.net/npm/@tailwindcss/browser@4"></script>
 <script src="https://cdnjs.cloudflare.com/ajax/libs/gsap/3.11.4/gsap.min.js"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css" />
</head>
<body>
<?php include('./components/header.php')?>

<?php 
$page_title = "Careers at Ocentra Group";

// PHPMailer setup
use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

require 'PHPMailer-master/PHPMailer/Exception.php';
require 'PHPMailer-master/PHPMailer/PHPMailer.php';
require 'PHPMailer-master/PHPMailer/SMTP.php';

// Form submission handling
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = $_POST['name'] ?? '';
    $email = $_POST['email'] ?? '';
    $phone = $_POST['phone'] ?? '';
    $position = $_POST['position'] ?? '';
    $cover_letter_text = $_POST['cover_letter'] ?? '';
    $resume = $_FILES['resume'] ?? null;
    $cover_letter_file = $_FILES['cover_letter_file'] ?? null;
    
    // Basic validation
    $errors = [];
    
    if (empty($name)) $errors[] = 'Full name is required';
    if (empty($email) || !filter_var($email, FILTER_VALIDATE_EMAIL)) $errors[] = 'Valid email is required';
    if (empty($position)) $errors[] = 'Please select a position';
    
    // Validate resume
    if ($resume && $resume['error'] === UPLOAD_ERR_OK) {
        $allowed_types = ['application/pdf', 'application/msword', 'application/vnd.openxmlformats-officedocument.wordprocessingml.document'];
        $max_size = 5 * 1024 * 1024; // 5MB
        
        if (!in_array($resume['type'], $allowed_types)) $errors[] = 'Resume: Only PDF and Word documents are allowed';
        if ($resume['size'] > $max_size) $errors[] = 'Resume file size must be less than 5MB';
    } else {
        $errors[] = 'Resume is required';
    }
    
    // Validate cover letter file if uploaded
    if ($cover_letter_file && $cover_letter_file['error'] === UPLOAD_ERR_OK) {
        if (!in_array($cover_letter_file['type'], $allowed_types)) $errors[] = 'Cover Letter: Only PDF and Word documents are allowed';
        if ($cover_letter_file['size'] > $max_size) $errors[] = 'Cover letter file size must be less than 5MB';
    }
    
    if (empty($errors)) {
        $mail = new PHPMailer(true);
        
        try {
            // Server settings
            $mail->isSMTP();
            $mailCfg = file_exists(__DIR__ . '/mail-config.php') ? require __DIR__ . '/mail-config.php' : require __DIR__ . '/mail-config.example.php';
            $mail->Host       = $mailCfg['host'];
            $mail->SMTPAuth   = true;
            $mail->Username   = $mailCfg['username'];
            $mail->Password   = ($mailCfg['careers_password'] ?? $mailCfg['password']);
            $mail->SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS;
            $mail->Port       = (int) $mailCfg['port'];
            
            // Recipients
            $mail->setFrom('noreply@ocentragroup.org', 'Ocentra Group Careers');
            $mail->addAddress($mailCfg['careers_to'], 'HR Department');
            $mail->addReplyTo($email, $name);
            
            // Attachments
            $mail->addAttachment($resume['tmp_name'], $resume['name']);
            if ($cover_letter_file && $cover_letter_file['error'] === UPLOAD_ERR_OK) {
                $mail->addAttachment($cover_letter_file['tmp_name'], $cover_letter_file['name']);
            }
            
            // Content
            $mail->isHTML(true);
            $mail->Subject = "Job Application for $position - $name";
            $mail->Body    = "
                <h2 style='color: #1a365d;'>New Job Application</h2>
                <p><strong>Position Applied For:</strong> $position</p>
                <p><strong>Applicant Name:</strong> $name</p>
                <p><strong>Email:</strong> $email</p>
                <p><strong>Phone:</strong> $phone</p>
                <h3 style='color: #1a365d; margin-top: 20px;'>Cover Letter:</h3>
                <div style='border-left: 3px solid #4299e1; padding-left: 15px; margin: 10px 0;'>
                    " . nl2br(htmlspecialchars($cover_letter_text)) . "
                </div>
                <p style='margin-top: 20px; color: #718096;'>
                    <em>This application was submitted through the Ocentra Group careers portal.</em>
                </p>
            ";
            
            $mail->send();
            $success_message = 'Thank you for your application! We have received your documents and will review them shortly.';
        } catch (Exception $e) {
            $errors[] = "Message could not be sent. Mailer Error: {$mail->ErrorInfo}";
        }
    }
}
?>

<!-- Application Form Section -->
<section id="apply-now" class="py-12 bg-gray-50">
    <div class="container mx-auto px-4 sm:px-6 lg:px-8">
        <div class="max-w-2xl mx-auto bg-white p-6 sm:p-8 md:p-10 rounded-lg shadow-md">
            <h2 class="text-2xl md:text-3xl font-bold text-center mb-8 text-blue-900">Apply for Position</h2>
            
            <?php if (!empty($errors)): ?>
                <div class="bg-red-100 border-l-4 border-red-500 text-red-700 p-4 mb-6 rounded">
                    <div class="flex">
                        <div class="flex-shrink-0">
                            <svg class="h-5 w-5 text-red-500" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" fill="currentColor">
                                <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zM8.707 7.293a1 1 0 00-1.414 1.414L8.586 10l-1.293 1.293a1 1 0 101.414 1.414L10 11.414l1.293 1.293a1 1 0 001.414-1.414L11.414 10l1.293-1.293a1 1 0 00-1.414-1.414L10 8.586 8.707 7.293z" clip-rule="evenodd" />
                            </svg>
                        </div>
                        <div class="ml-3">
                            <h3 class="text-sm font-medium">There were errors with your submission:</h3>
                            <div class="mt-2 text-sm">
                                <ul class="list-disc pl-5 space-y-1">
                                    <?php foreach ($errors as $error): ?>
                                        <li><?php echo htmlspecialchars($error); ?></li>
                                    <?php endforeach; ?>
                                </ul>
                            </div>
                        </div>
                    </div>
                </div>
            <?php endif; ?>
            
            <?php if (isset($success_message)): ?>
                <div class="bg-green-100 border-l-4 border-green-500 text-green-700 p-4 mb-6 rounded">
                    <div class="flex">
                        <div class="flex-shrink-0">
                            <svg class="h-5 w-5 text-green-500" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" fill="currentColor">
                                <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd" />
                            </svg>
                        </div>
                        <div class="ml-3">
                            <p class="text-sm font-medium"><?php echo htmlspecialchars($success_message); ?></p>
                        </div>
                    </div>
                </div>
            <?php else: ?>
                <form action="<?php echo htmlspecialchars($_SERVER['PHP_SELF']); ?>#apply-now" method="POST" enctype="multipart/form-data" class="space-y-6">
                    <!-- Personal Information -->
                    <div class="space-y-4">
                        <h3 class="text-lg font-medium text-gray-900 border-b pb-2">Personal Information</h3>
                        
                        <div>
                            <label for="name" class="block text-sm font-medium text-gray-700">Full Name *</label>
                            <input type="text" id="name" name="name" required value="<?php echo htmlspecialchars($_POST['name'] ?? ''); ?>"
                                class="mt-1 block w-full border border-gray-300 rounded-md shadow-sm py-2 px-3 sm:text-sm focus:outline-none focus:ring-blue-500 focus:border-blue-500">
                        </div>
                        
                        <div class="grid grid-cols-1 gap-4 sm:grid-cols-2">
                            <div>
                                <label for="email" class="block text-sm font-medium text-gray-700">Email *</label>
                                <input type="email" id="email" name="email" required value="<?php echo htmlspecialchars($_POST['email'] ?? ''); ?>"
                                    class="mt-1 block w-full border border-gray-300 rounded-md shadow-sm py-2 px-3 sm:text-sm focus:outline-none focus:ring-blue-500 focus:border-blue-500">
                            </div>
                            
                            <div>
                                <label for="phone" class="block text-sm font-medium text-gray-700">Phone Number</label>
                                <input type="tel" id="phone" name="phone" value="<?php echo htmlspecialchars($_POST['phone'] ?? ''); ?>"
                                    class="mt-1 block w-full border border-gray-300 rounded-md shadow-sm py-2 px-3 sm:text-sm focus:outline-none focus:ring-blue-500 focus:border-blue-500">
                            </div>
                        </div>
                    </div>
                    
                    <!-- Position Information -->
                    <div class="space-y-4">
                        <h3 class="text-lg font-medium text-gray-900 border-b pb-2">Position Information</h3>
                        
                        <div>
                            <label for="position" class="block text-sm font-medium text-gray-700">Position Applying For *</label>
                            <select id="position" name="position" required
                                class="mt-1 block w-full border border-gray-300 rounded-md shadow-sm py-2 px-3 sm:text-sm focus:outline-none focus:ring-blue-500 focus:border-blue-500">
                                <option value="">Select a position</option>
                                <option value="IT Support Specialist" <?= (isset($_POST['position']) && $_POST['position'] === 'IT Support Specialist') ? 'selected' : '' ?>>IT Support Specialist</option>
                                <option value="Solar Energy Consultant" <?= (isset($_POST['position']) && $_POST['position'] === 'Solar Energy Consultant') ? 'selected' : '' ?>>Solar Energy Consultant</option>
                                <option value="Visa Processing Officer" <?= (isset($_POST['position']) && $_POST['position'] === 'Visa Processing Officer') ? 'selected' : '' ?>>Visa Processing Officer</option>
                                <option value="Training Coordinator" <?= (isset($_POST['position']) && $_POST['position'] === 'Training Coordinator') ? 'selected' : '' ?>>Training Coordinator</option>
                                <option value="Sales Executive" <?= (isset($_POST['position']) && $_POST['position'] === 'Sales Executive') ? 'selected' : '' ?>>Sales Executive</option>
                            </select>
                        </div>
                    </div>
                    
                    <!-- Documents -->
                    <div class="space-y-4">
                        <h3 class="text-lg font-medium text-gray-900 border-b pb-2">Documents</h3>
                        
                        <div>
                            <label for="resume" class="block text-sm font-medium text-gray-700">Resume/CV *</label>
                            <p class="mt-1 text-xs text-gray-500">Please upload your resume (PDF or Word, max 5MB)</p>
                            <input type="file" id="resume" name="resume" required accept=".pdf,.doc,.docx"
                                class="mt-2 block w-full text-sm border border-gray-300 rounded-md shadow-sm py-2 px-3 focus:outline-none focus:ring-blue-500 focus:border-blue-500 file:mr-4 file:py-2 file:px-4 file:rounded-md file:border-0 file:text-sm file:font-semibold file:bg-blue-50 file:text-blue-900 hover:file:bg-blue-100">
                        </div>
                        
                        <div>
                            <label for="cover_letter_file" class="block text-sm font-medium text-gray-700">Cover Letter (Optional)</label>
                            <p class="mt-1 text-xs text-gray-500">Upload your cover letter as a document (PDF or Word, max 5MB)</p>
                            <input type="file" id="cover_letter_file" name="cover_letter_file" accept=".pdf,.doc,.docx"
                                class="mt-2 block w-full text-sm border border-gray-300 rounded-md shadow-sm py-2 px-3 focus:outline-none focus:ring-blue-800 focus:border-blue-500 file:mr-4 file:py-2 file:px-4 file:rounded-md file:border-0 file:text-sm file:font-semibold file:bg-blue-50 file:text-blue-900 hover:file:bg-blue-100">
                        </div>
                        
                        <div>
                            <label for="cover_letter" class="block text-sm font-medium text-gray-700">Or write your cover letter here:</label>
                            <textarea id="cover_letter" name="cover_letter" rows="6"
                                class="mt-1 block w-full border border-gray-300 rounded-md shadow-sm py-2 px-3 sm:text-sm focus:outline-none focus:ring-blue-500 focus:border-blue-500"><?php echo htmlspecialchars($_POST['cover_letter'] ?? ''); ?></textarea>
                        </div>
                    </div>
                    
                    <!-- Submit Button -->
                    <div>
                        <button type="submit"
                            class="w-full flex justify-center py-3 px-4 border border-transparent rounded-md shadow-sm text-sm font-medium text-white bg-blue-900 hover:bg-blue-800 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-500 transition-colors duration-200">
                            Submit Application
                        </button>
                    </div>
                </form>
            <?php endif; ?>
        </div>
        
        <!-- Direct Application Option -->
        <div class="mt-12 bg-blue-50 border-l-4 border-blue-400 p-6 rounded-lg max-w-2xl mx-auto">
            <div class="flex items-start">
                <div class="flex-shrink-0">
                    <svg class="h-6 w-6 text-blue-900" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z" />
                    </svg>
                </div>
                <div class="ml-3">
                    <h3 class="text-lg font-medium text-blue-900">Prefer to email directly?</h3>
                    <div class="mt-2 text-blue-900">
                        <p>You can send your application directly to:</p>
                        <div class="mt-2 flex items-center">
                            <span class="font-mono bg-blue-100 px-3 py-2 rounded-md text-blue-900">
                                hr@ocentragroup.org
                            </span>
                            <button onclick="copyToClipboard('hr@ocentragroup.org')" 
                                    class="ml-2 p-2 text-blue-900 hover:text-blue-900 focus:outline-none"
                                    title="Copy to clipboard">
                                <svg class="h-5 w-5" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 5H6a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2v-1M8 5a2 2 0 002 2h2a2 2 0 002-2M8 5a2 2 0 012-2h2a2 2 0 012 2m0 0h2a2 2 0 012 2v3m2 4H10m0 0l3-3m-3 3l3 3" />
                                </svg>
                            </button>
                        </div>
                        <p class="mt-2 text-sm text-blue-900">Please include the position title in your email subject.</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Floating Action Buttons Container -->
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

<script>
function copyToClipboard(text) {
    navigator.clipboard.writeText(text).then(function() {
        alert('Email address copied to clipboard!');
    }, function(err) {
        console.error('Could not copy text: ', err);
    });
}
</script>

<?php include('./components/footer.php')?>  
</body>
</html>