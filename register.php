<?php
$pageTitle = "Member Registration";
require_once __DIR__ . '/config/db.php';
include 'includes/header.php';

$departments = $pdo->query("SELECT id, name FROM departments ORDER BY name")->fetchAll();
?>

<div class="panel">
    <div class="panel-header">
        <div>
            <h1>Member Registration</h1>
            <div class="sub">Fields marked <span class="required">*</span> are required.</div>
        </div>
        <a href="index.php" class="btn btn-outline btn-sm">← Back to Home</a>
    </div>

    <?php if (isset($_GET['registered']) && $_GET['registered'] === '1'): ?>
        <div class="alert alert-success" id="successBanner">
            ✅ Thank you! Your registration has been received by the church office.
        </div>
    <?php elseif (isset($_GET['error'])): ?>
        <div class="alert alert-error">⚠️ <?php echo htmlspecialchars($_GET['error']); ?></div>
    <?php endif; ?>

    <form action="save_member.php" method="POST" enctype="multipart/form-data" novalidate>
        <div class="form-grid">

            <div class="field">
                <label>Full Name <span class="required">*</span></label>
                <input type="text" name="full_name" required>
            </div>

            <div class="field">
                <label>Gender <span class="required">*</span></label>
                <div class="field-radio-group">
                    <label><input type="radio" name="gender" value="Male" required> Male</label>
                    <label><input type="radio" name="gender" value="Female" required> Female</label>
                </div>
            </div>

            <div class="field">
                <label>Date of Birth</label>
                <input type="date" name="date_of_birth" max="<?php echo date('Y-m-d'); ?>">
            </div>

            <div class="field">
                <label>Phone Number <span class="required">*</span></label>
                <input type="tel" name="phone_number" required placeholder="e.g. 0244 123 456">
            </div>

            <div class="field">
                <label>Email Address</label>
                <input type="email" name="email">
            </div>

            <div class="field">
                <label>Membership / Joining Date</label>
                <input type="date" name="membership_date" max="<?php echo date('Y-m-d'); ?>">
            </div>

            <div class="field full">
                <label>Address</label>
                <input type="text" name="address" placeholder="House number, street, town">
            </div>

            <div class="field full">
                <label>Department (optional)</label>
                <select name="department_id">
                    <option value="">— No department yet —</option>
                    <?php foreach ($departments as $d): ?>
                        <option value="<?php echo $d['id']; ?>"><?php echo htmlspecialchars($d['name']); ?></option>
                    <?php endforeach; ?>
                </select>
            </div>

            <div class="field full">
                <label>Photo (optional)</label>
                <input type="file" name="photo" accept="image/png, image/jpeg, image/jpg">
            </div>

        </div>

        <div class="form-actions">
            <button type="submit" class="btn btn-primary">Submit Registration</button>
            <a href="index.php" class="btn btn-outline">Cancel</a>
        </div>
    </form>
</div>

<script>
const successBanner = document.getElementById('successBanner');
if (successBanner) {
    setTimeout(() => { successBanner.style.transition = 'opacity .4s'; successBanner.style.opacity = '0'; }, 4000);
}
</script>

<?php include 'includes/footer.php'; ?>
