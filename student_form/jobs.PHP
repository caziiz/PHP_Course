<?php
// Job Applicant Form (Forms & Validation)
session_start();

$errors = [];
$old = [];          // keep form data after submit
$firstError = '';   // name of first invalid field, used to focus the user there

$jobs = ["Waiter", "Staff", "Manager", "Assistant", "Supervisor", "Chef"];
$departments = ["Main branch", "Second branch", "Howlwadaag branch", "Hilwaa branch", "Marko branch"];
$extensions = ["pdf"];          // allowed file extensions
$maxSize = 2 * 1024 * 1024;     // 2MB

// Field list (in form order): control name => label shown in error message
$required = [
    'name'       => 'Full name',
    'email'      => 'Email',
    'pob'        => 'Place of birth',
    'dob'        => 'Date of birth',
    'telephone'  => 'Telephone',
    'gender'     => 'Gender',
    'address'    => 'Address',
    'job_id'     => 'Job ID',
    'jobs'       => 'Job title',
    'department' => 'Department',
    'shift'      => 'Shift',
    'regdate'    => 'Application date',
];

if (isset($_POST['submit'])) {
    // 1) Empty checks for every field
    foreach ($required as $field => $label) {
        $old[$field] = isset($_POST[$field]) ? trim($_POST[$field]) : '';
        if ($old[$field] === '') {
            $errors[$field] = "Please enter your $label.";
        }
    }
    if (isset($errors['gender']))     $errors['gender'] = "Please select your gender.";
    if (isset($errors['jobs']))       $errors['jobs'] = "Please select a job title.";
    if (isset($errors['department'])) $errors['department'] = "Please select a department.";

    // 2) Name: letters and spaces only
    if (!isset($errors['name']) && !preg_match("/^[A-Za-z ]+$/", $old['name'])) {
        $errors['name'] = "Full name may contain only letters and spaces.";
    }

    // 3) Email format
    if (!isset($errors['email']) && !filter_var($old['email'], FILTER_VALIDATE_EMAIL)) {
        $errors['email'] = "Please enter a valid email address (e.g. name@example.com).";
    }

    // 4) Telephone: digits, +, spaces, dashes (7-15 characters)
    if (!isset($errors['telephone']) && !preg_match("/^\+?[0-9 \-]{7,15}$/", $old['telephone'])) {
        $errors['telephone'] = "Please enter a valid telephone number (7-15 digits).";
    }

    // 5) Selected values must be in the allowed lists
    if (!isset($errors['jobs']) && !in_array($old['jobs'], $jobs)) {
        $errors['jobs'] = "Please select a valid job title.";
    }
    if (!isset($errors['department']) && !in_array($old['department'], $departments)) {
        $errors['department'] = "Please select a valid department.";
    }

    // 6) File upload: chosen? extension allowed? size? real PDF?
    $ext = '';
    if (empty($_FILES['pdf']['name'])) {
        $errors['pdf'] = "Please upload your CV (PDF).";
    } elseif ($_FILES['pdf']['error'] !== UPLOAD_ERR_OK) {
        $errors['pdf'] = "The PDF could not be uploaded. Please try again.";
    } else {
        $name_ext = explode(".", $_FILES['pdf']['name']);
        $ext = strtolower(end($name_ext));
        if (!in_array($ext, $extensions)) {
            $errors['pdf'] = "File extension .$ext is not allowed. Use: " . implode(", ", $extensions) . ".";
        } elseif ($_FILES['pdf']['size'] > $maxSize) {
            $errors['pdf'] = "PDF is too big. Maximum size is 2MB.";
        } elseif ((new finfo(FILEINFO_MIME_TYPE))->file($_FILES['pdf']['tmp_name']) !== 'application/pdf') {
            $errors['pdf'] = "The selected file is not a valid PDF.";
        }
    }

    // 7) All good: move file (renamed after job ID), save data, redirect
    if (empty($errors)) {
        if (!is_dir("uploads")) mkdir("uploads", 0755, true);
        $fileName = preg_replace("/[^A-Za-z0-9_-]/", "_", $old['job_id']) . "." . $ext;
        $target = "uploads/" . $fileName;
        if (file_exists($target)) unlink($target);   // replace older CV with same job ID
        if (move_uploaded_file($_FILES['pdf']['tmp_name'], $target)) {
            $old['pdf'] = $target;
            $_SESSION['jobApplicant'] = $old;
            header("Location: jobs_result.php");
            exit;
        } else {
            $errors['pdf'] = "Server could not save the PDF. Check the uploads folder permissions.";
        }
    }

    // First field (in form order) with an error
    foreach (array_merge(array_keys($required), ['pdf']) as $f) {
        if (isset($errors[$f])) { $firstError = $f; break; }
    }
}

// helpers
function val($k) { global $old; return htmlspecialchars($old[$k] ?? '', ENT_QUOTES); }
function inv($k) { global $errors; return isset($errors[$k]) ? ' is-invalid' : ''; }
function err($k) { global $errors; return isset($errors[$k]) ? '<div class="invalid-feedback d-block">' . htmlspecialchars($errors[$k]) . '</div>' : ''; }
function sel($k, $v) { global $old; return (($old[$k] ?? '') === $v) ? ' selected' : ''; }
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>Job Applicant</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
<style>
  body { background:#f0f3f8; }
  .card-header { background:#0d3b66; color:#fff; }
  legend.section { font-size:1.1rem; font-weight:600; color:#0d3b66; border-bottom:2px solid #0d3b66; padding-bottom:.3rem; }
</style>
</head>
<body>
<div class="container py-4" style="max-width:900px">
  <div class="card shadow-sm">
    <div class="card-header text-center py-3">
      <h4 class="mb-0">Job Applicant</h4>
    </div>
    <div class="card-body p-4">

      <?php if ($errors): ?>
        <div class="alert alert-danger">
          <strong>Please fix <?= count($errors) ?> problem(s):</strong>
          <ul class="mb-0">
            <?php foreach ($errors as $e) echo "<li>" . htmlspecialchars($e) . "</li>"; ?>
          </ul>
        </div>
      <?php endif; ?>

      <form method="post" enctype="multipart/form-data" novalidate>

        <!-- ================= PERSONAL INFORMATION ================= -->
        <fieldset class="mb-4">
          <legend class="section">Personal Information</legend>
          <div class="row g-3">
            <div class="col-md-6">
              <label class="form-label" for="name">Full Name</label>
              <input type="text" class="form-control<?= inv('name') ?>" id="name" name="name" value="<?= val('name') ?>">
              <?= err('name') ?>
            </div>
            <div class="col-md-6">
              <label class="form-label" for="email">Email</label>
              <input type="text" class="form-control<?= inv('email') ?>" id="email" name="email" value="<?= val('email') ?>">
              <?= err('email') ?>
            </div>
            <div class="col-md-6">
              <label class="form-label" for="pob">Place of Birth (POB)</label>
              <input type="text" class="form-control<?= inv('pob') ?>" id="pob" name="pob" value="<?= val('pob') ?>">
              <?= err('pob') ?>
            </div>
            <div class="col-md-6">
              <label class="form-label" for="dob">Date of Birth (DOB)</label>
              <input type="date" class="form-control<?= inv('dob') ?>" id="dob" name="dob" value="<?= val('dob') ?>">
              <?= err('dob') ?>
            </div>
            <div class="col-md-6">
              <label class="form-label" for="telephone">Telephone</label>
              <input type="tel" class="form-control<?= inv('telephone') ?>" id="telephone" name="telephone" value="<?= val('telephone') ?>">
              <?= err('telephone') ?>
            </div>
            <div class="col-md-6">
              <label class="form-label d-block">Gender</label>
              <div class="form-check form-check-inline mt-2">
                <input class="form-check-input" type="radio" name="gender" id="gmale" value="Male" <?= val('gender')==='Male' ? 'checked' : '' ?>>
                <label class="form-check-label" for="gmale">Male</label>
              </div>
              <div class="form-check form-check-inline">
                <input class="form-check-input" type="radio" name="gender" id="gfemale" value="Female" <?= val('gender')==='Female' ? 'checked' : '' ?>>
                <label class="form-check-label" for="gfemale">Female</label>
              </div>
              <?= err('gender') ?>
            </div>
            <div class="col-12">
              <label class="form-label" for="address">Address</label>
              <textarea class="form-control<?= inv('address') ?>" id="address" name="address" rows="2"><?= val('address') ?></textarea>
              <?= err('address') ?>
            </div>
            <div class="col-12">
              <label class="form-label" for="pdf">CV (PDF, max 2MB)</label>
              <input type="file" class="form-control<?= inv('pdf') ?>" id="pdf" name="pdf" accept=".pdf,application/pdf">
              <?= err('pdf') ?>
            </div>
          </div>
        </fieldset>

        <!-- ================= JOB DETAILS ================= -->
        <fieldset class="mb-4">
          <legend class="section">Job Details</legend>
          <div class="row g-3">
            <div class="col-md-4">
              <label class="form-label" for="job_id">Job ID</label>
              <input type="text" class="form-control<?= inv('job_id') ?>" id="job_id" name="job_id" value="<?= val('job_id') ?>">
              <?= err('job_id') ?>
            </div>
            <div class="col-md-4">
              <label class="form-label" for="jobs">Job Title</label>
              <select class="form-select<?= inv('jobs') ?>" id="jobs" name="jobs">
                <option value="">-- Select --</option>
                <?php foreach ($jobs as $j): ?>
                  <option value="<?= htmlspecialchars($j) ?>"<?= sel('jobs', $j) ?>><?= htmlspecialchars($j) ?></option>
                <?php endforeach; ?>
              </select>
              <?= err('jobs') ?>
            </div>
            <div class="col-md-4">
              <label class="form-label" for="department">Department</label>
              <select class="form-select<?= inv('department') ?>" id="department" name="department">
                <option value="">-- Select --</option>
                <?php foreach ($departments as $d): ?>
                  <option value="<?= htmlspecialchars($d) ?>"<?= sel('department', $d) ?>><?= htmlspecialchars($d) ?></option>
                <?php endforeach; ?>
              </select>
              <?= err('department') ?>
            </div>
            <div class="col-md-6">
              <label class="form-label" for="shift">Shift</label>
              <input type="text" class="form-control<?= inv('shift') ?>" id="shift" name="shift" placeholder="e.g. Morning" value="<?= val('shift') ?>">
              <?= err('shift') ?>
            </div>
            <div class="col-md-6">
              <label class="form-label" for="regdate">Application Date</label>
              <input type="date" class="form-control<?= inv('regdate') ?>" id="regdate" name="regdate" value="<?= val('regdate') ?>">
              <?= err('regdate') ?>
            </div>
          </div>
        </fieldset>

        <div class="d-flex gap-2 justify-content-end">
          <a href="jobs.php" class="btn btn-outline-secondary">Reset form</a>
          <button type="submit" name="submit" class="btn btn-primary px-4">Submit Application</button>
        </div>
      </form>
    </div>
  </div>
</div>

<!-- ================= CLIENT-SIDE VALIDATION (jQuery) ================= -->
<script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
<script>
$(document).ready(function () {

    function setError(sel, msg) {
        var $f = $(sel);
        $f.removeClass("is-valid").addClass("is-invalid");
        $f.parent().find(".invalid-feedback").remove();
        $f.after('<div class="invalid-feedback d-block">' + msg + '</div>');
    }

    function setValid(sel) {
        var $f = $(sel);
        $f.removeClass("is-invalid").addClass("is-valid");
        $f.parent().find(".invalid-feedback").remove();
    }

    // Required text fields: selector => label
    var required = {
        "#name": "Full name", "#email": "Email", "#pob": "Place of birth",
        "#dob": "Date of birth", "#telephone": "Telephone", "#address": "Address",
        "#job_id": "Job ID", "#shift": "Shift", "#regdate": "Application date"
    };

    // Each rule returns an error message, or "" if the value is OK
    var rules = {};
    $.each(required, function (sel, label) {
        rules[sel] = function (v) { return v === "" ? "Please enter your " + label + "." : ""; };
    });

    // Extra rules on top of "required"
    var baseName = rules["#name"];
    rules["#name"] = function (v) {
        var e = baseName(v);
        if (e) return e;
        return /^[A-Za-z ]+$/.test(v) ? "" : "Full name may contain only letters and spaces.";
    };

    var baseEmail = rules["#email"];
    rules["#email"] = function (v) {
        var e = baseEmail(v);
        if (e) return e;
        return /^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(v) ? "" : "Please enter a valid email address (e.g. name@example.com).";
    };

    var basePhone = rules["#telephone"];
    rules["#telephone"] = function (v) {
        var e = basePhone(v);
        if (e) return e;
        return /^\+?[0-9 \-]{7,15}$/.test(v) ? "" : "Please enter a valid telephone number (7-15 digits).";
    };

    rules["#jobs"] = function (v) { return v === "" ? "Please select a job title." : ""; };
    rules["#department"] = function (v) { return v === "" ? "Please select a department." : ""; };

    // Validate one field, show the result, return true if valid
    function check(sel) {
        var msg = rules[sel]($(sel).val().trim());
        if (msg) { setError(sel, msg); return false; }
        setValid(sel);
        return true;
    }

    // CV file: chosen? .pdf? max 2MB?
    function checkFile() {
        var file = $("#pdf")[0].files[0];
        if (!file) { setError("#pdf", "Please upload your CV (PDF)."); return false; }
        if (file.name.split(".").pop().toLowerCase() !== "pdf") {
            setError("#pdf", "Only .pdf files are allowed."); return false;
        }
        if (file.size > 2 * 1024 * 1024) {
            setError("#pdf", "PDF is too big. Maximum size is 2MB."); return false;
        }
        setValid("#pdf");
        return true;
    }

    // Gender radios
    function checkGender() {
        var $box = $("#gmale").closest(".col-md-6");
        $box.find(".invalid-feedback").remove();
        if (!$("input[name='gender']:checked").val()) {
            $box.append('<div class="invalid-feedback d-block">Please select your gender.</div>');
            return false;
        }
        return true;
    }

    // Live validation
    $.each(rules, function (sel) {
        $(sel).on("blur change", function () { check(sel); });
    });
    $("#pdf").on("change", checkFile);
    $("input[name='gender']").on("change", checkGender);

    // Validate everything before submit
    $("form").on("submit", function (event) {
        var firstBad = null;

        $.each(rules, function (sel) {
            if (!check(sel) && !firstBad) firstBad = sel;
        });
        if (!checkGender() && !firstBad) firstBad = "#gmale";
        if (!checkFile() && !firstBad) firstBad = "#pdf";

        if (firstBad) {
            event.preventDefault();
            $(firstBad)[0].scrollIntoView({ behavior: "smooth", block: "center" });
            $(firstBad).focus();
        }
    });
});
</script>

<?php if ($firstError): ?>
<script>
  // Put the user at the first field that needs attention
  var f = document.getElementById(<?= json_encode($firstError === 'gender' ? 'gmale' : $firstError) ?>);
  if (f) { f.scrollIntoView({behavior:'smooth', block:'center'}); f.focus(); }
</script>
<?php endif; ?>
</body>
</html>