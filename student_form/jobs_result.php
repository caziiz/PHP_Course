<?php
// Displays the submitted job applicant information in a table
session_start();
if (empty($_SESSION['jobApplicant'])) {
    header("Location: jobs.php");
    exit;
}
$s = $_SESSION['jobApplicant'];
function h($v) { return htmlspecialchars((string)$v, ENT_QUOTES); }

$sections = [
    "Personal Information" => [
        'Full Name' => 'name', 'Email' => 'email', 'Place of Birth' => 'pob',
        'Date of Birth' => 'dob', 'Telephone' => 'telephone', 'Gender' => 'gender',
        'Address' => 'address',
    ],
    "Job Details" => [
        'Job ID' => 'job_id', 'Job Title' => 'jobs', 'Department' => 'department',
        'Shift' => 'shift', 'Application Date' => 'regdate',
    ],
];
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>Application Submitted</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
<style>
  body { background:#f0f3f8; }
  .card-header { background:#0d3b66; color:#fff; }
  th.sec { background:#0d3b66 !important; color:#fff; }
</style>
</head>
<body>
<div class="container py-4" style="max-width:800px">
  <div class="card shadow-sm">
    <div class="card-header text-center py-3">
      <h4 class="mb-0">Application Submitted</h4>
      <small>Submitted job applicant information</small>
    </div>
    <div class="card-body p-4">
      <div class="alert alert-success">Thank you, <strong><?= h($s['name']) ?></strong>. Your application was submitted successfully.</div>

      <table class="table table-bordered table-striped align-middle">
        <?php foreach ($sections as $title => $fields): ?>
          <thead><tr><th colspan="2" class="sec"><?= h($title) ?></th></tr></thead>
          <tbody>
            <?php foreach ($fields as $label => $key): ?>
              <tr><th style="width:35%"><?= h($label) ?></th><td><?= nl2br(h($s[$key] ?? '')) ?></td></tr>
            <?php endforeach; ?>
            <?php if ($title === "Job Details"): ?>
              <tr>
                <th style="width:35%">CV (PDF)</th>
                <td><a href="<?= h($s['pdf']) ?>" target="_blank" class="btn btn-sm btn-outline-primary">View CV</a></td>
              </tr>
            <?php endif; ?>
          </tbody>
        <?php endforeach; ?>
      </table>

      <div class="text-end">
        <a href="index.php" class="btn btn-primary">Add another applicant</a>
      </div>
    </div>
  </div>
</div>
</body>
</html>