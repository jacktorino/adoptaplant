<?php
/**
 * register.php
 * Public-facing form for registering a new plant into the Campus Plant
 * Registry. Inserts directly into the same `plants` table that
 * admin.php manages and plants_api.php reads from.
 */

require_once __DIR__ . '/config.php';

$errors = [];
$success = false;

// Pull existing campus names so the field can suggest what's already
// in use (via <datalist>), without forcing a fixed dropdown list.
$existingCampuses = [];
$campusStmt = $pdo->query("SELECT DISTINCT campus FROM plants WHERE campus IS NOT NULL AND campus <> '' ORDER BY campus ASC");
if ($campusStmt) {
    $existingCampuses = $campusStmt->fetchAll(PDO::FETCH_COLUMN);
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $campus             = trim($_POST['campus'] ?? '');
    $scientific_name    = trim($_POST['scientific_name'] ?? '');
    $common_name        = trim($_POST['common_name'] ?? '');
    $description        = trim($_POST['description'] ?? '');
    $uses                = trim($_POST['uses'] ?? '');
    $assigned_unit       = trim($_POST['assigned_unit'] ?? '');
    $assigned_personnel  = trim($_POST['assigned_personnel'] ?? '');
    $remarks             = trim($_POST['remarks'] ?? '');
    $status              = 'available'; // newly registered plants start as available

    // ---- validation ----
    if ($common_name === '') {
        $errors[] = 'Common name is required.';
    }
    if ($campus === '') {
        $errors[] = 'Campus is required.';
    }

    // ---- image upload (optional) ----
    $imagePath = null;
    if (isset($_FILES['image']) && $_FILES['image']['error'] !== UPLOAD_ERR_NO_FILE) {

        if ($_FILES['image']['error'] !== UPLOAD_ERR_OK) {
            $errors[] = 'There was a problem uploading the photo. Please try again.';
        } else {
            $allowedTypes = [
                'image/jpeg' => 'jpg',
                'image/png'  => 'png',
                'image/webp' => 'webp',
                'image/gif'  => 'gif',
            ];
            $finfo    = finfo_open(FILEINFO_MIME_TYPE);
            $mimeType = finfo_file($finfo, $_FILES['image']['tmp_name']);
            finfo_close($finfo);

            $maxBytes = 5 * 1024 * 1024; // 5 MB

            if (!isset($allowedTypes[$mimeType])) {
                $errors[] = 'Photo must be a JPG, PNG, WEBP, or GIF file.';
            } elseif ($_FILES['image']['size'] > $maxBytes) {
                $errors[] = 'Photo must be smaller than 5 MB.';
            } else {
                $uploadDir = __DIR__ . '/uploads/plants/';
                if (!is_dir($uploadDir)) {
                    mkdir($uploadDir, 0755, true);
                }

                $ext      = $allowedTypes[$mimeType];
                $filename = 'plant_' . date('Ymd_His') . '_' . bin2hex(random_bytes(6)) . '.' . $ext;

                if (move_uploaded_file($_FILES['image']['tmp_name'], $uploadDir . $filename)) {
                    $imagePath = 'uploads/plants/' . $filename;
                } else {
                    $errors[] = 'Could not save the uploaded photo. Please try again.';
                }
            }
        }
    }

    // ---- insert ----
    if (empty($errors)) {
        try {
            $stmt = $pdo->prepare(
                "INSERT INTO plants
                    (campus, scientific_name, common_name, description, uses, assigned_unit, assigned_personnel, remarks, status, image)
                 VALUES (:campus, :scientific_name, :common_name, :description, :uses, :assigned_unit, :assigned_personnel, :remarks, :status, :image)"
            );
            $stmt->execute([
                ':campus'             => $campus,
                ':scientific_name'    => $scientific_name,
                ':common_name'        => $common_name,
                ':description'        => $description,
                ':uses'               => $uses,
                ':assigned_unit'      => $assigned_unit,
                ':assigned_personnel' => $assigned_personnel,
                ':remarks'            => $remarks,
                ':status'             => $status,
                ':image'              => $imagePath,
            ]);

            header('Location: register.php?success=1');
            exit;
        } catch (PDOException $e) {
            $errors[] = 'Something went wrong saving this plant. Please try again.';
        }
    }
}

$success = isset($_GET['success']);
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Register a Plant — Campus Plant Registry</title>

<script src="https://cdn.tailwindcss.com"></script>
<script src="https://unpkg.com/lucide@latest"></script>

<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Fraunces:ital,opsz,wght@0,9..144,400;0,9..144,500;0,9..144,600;0,9..144,700;1,9..144,500;1,9..144,600&family=Inter:wght@400;500;600;700&family=IBM+Plex+Mono:wght@500;600&display=swap" rel="stylesheet">

<style>
  :root{
    --bg:#F6F3EC;
    --paper:#FBFAF6;
    --primary:#2F6B4F;
    --primary-dark:#234F3B;
    --sage:#6E8F5C;
    --light-green:#E2EBDD;
    --text:#223529;
    --muted:#65736B;
    --border:#E4E0D2;
  }
  html,body{background:var(--bg);}
  .font-display{font-family:'Fraunces',serif;}
  .font-body{font-family:'Inter',sans-serif;}
  .font-tag{font-family:'IBM Plex Mono',monospace;}
  ::selection{background:#CFE3D6;}

  .glass-surface{
    background-color: rgba(251,250,246,.7);
    backdrop-filter: blur(14px) saturate(1.1);
    -webkit-backdrop-filter: blur(14px) saturate(1.1);
    border: 1px solid rgba(255,255,255,.6);
  }

  .field-input, .field-textarea{
    width:100%;
    background:#FBFAF6;
    border:1px solid var(--border);
    border-radius:12px;
    padding:12px 14px;
    font-family:'Inter',sans-serif;
    font-size:14px;
    color:var(--text);
    transition: border-color .2s ease, box-shadow .2s ease;
  }
  .field-input:focus, .field-textarea:focus{
    outline:none;
    border-color: var(--primary);
    box-shadow: 0 0 0 3px rgba(47,107,79,.12);
  }
  .field-label{
    font-family:'IBM Plex Mono',monospace;
    font-size:10px;
    letter-spacing:.1em;
    text-transform:uppercase;
    color:#65736B;
    margin-bottom:6px;
    display:block;
  }
  .field-required::after{
    content:" *";
    color:#B0473F;
  }

  .btn-primary{
    transition: transform .25s ease, box-shadow .25s ease, background-color .25s ease;
  }
  .btn-primary:hover{ transform: translateY(-2px); box-shadow: 0 16px 34px -14px rgba(47,107,79,.55); }
  .btn-primary:active{ transform: translateY(0) scale(.98); }

  .upload-drop{
    border:1.5px dashed var(--border);
    border-radius:16px;
    background:#FBFAF6;
    transition: border-color .2s ease, background-color .2s ease;
  }
  .upload-drop.drag-over{
    border-color: var(--primary);
    background: rgba(47,107,79,.05);
  }

  a:focus-visible, button:focus-visible, input:focus-visible, textarea:focus-visible{
    outline: 2px solid var(--primary);
    outline-offset: 2px;
    border-radius: 6px;
  }
</style>
</head>
<body class="font-body text-[#223529] antialiased">

<!-- ============================================================
     HEADER
============================================================= -->
<header class="px-5 md:px-10 py-5 border-b border-[#E4E0D2]">
  <div class="max-w-3xl mx-auto flex items-center justify-between">
    <a href="index.php" class="flex items-center gap-2.5 group">
      <span class="w-9 h-9 rounded-full bg-[#E2EBDD] flex items-center justify-center shrink-0 group-hover:bg-[#d6e4cd] transition-colors">
        <i data-lucide="leaf" style="width:18px;height:18px;color:#2F6B4F"></i>
      </span>
      <span class="flex flex-col leading-none">
        <span class="font-display text-[15px] text-[#223529]">Adopt A Plant</span>
        <span class="font-tag text-[9px] tracking-[0.16em] uppercase text-[#6E8F5C]">University Campus</span>
      </span>
    </a>
    <a href="index.php" class="font-body text-[13.5px] text-[#3A473F] hover:text-[#2F6B4F] transition-colors inline-flex items-center gap-1.5">
      <i data-lucide="arrow-left" style="width:14px;height:14px"></i> Back to Registry
    </a>
  </div>
</header>

<main class="px-5 md:px-10 py-14 md:py-20">
  <div class="max-w-3xl mx-auto">

    <div class="mb-10">
      <p class="font-tag text-[10px] tracking-[0.22em] uppercase text-[#6E8F5C] mb-4">Register a Plant</p>
      <h1 class="font-display text-[32px] md:text-[42px] text-[#223529] leading-tight">Give a campus plant its own QR tag</h1>
      <p class="font-body text-[15px] leading-relaxed text-[#65736B] mt-4 max-w-xl">
        Fill in what you know about the plant below. Once submitted, it's added to the registry as <span class="font-medium text-[#223529]">available</span>, and a caretaker or department can be assigned to it later.
      </p>
    </div>

    <?php if ($success): ?>
      <div class="glass-surface rounded-2xl p-6 mb-8 flex items-start gap-4 border-[#B9C9AD]">
        <span class="w-10 h-10 rounded-full bg-[#E2EBDD] flex items-center justify-center shrink-0">
          <i data-lucide="check" style="width:18px;height:18px;color:#2F6B4F"></i>
        </span>
        <div>
          <p class="font-display text-lg text-[#223529]">Plant registered successfully</p>
          <p class="font-body text-[13.5px] text-[#65736B] mt-1">It now appears in the campus registry. You can register another one below, or head back to browse the full list.</p>
        </div>
      </div>
    <?php endif; ?>

    <?php if (!empty($errors)): ?>
      <div class="rounded-2xl p-5 mb-8 bg-[#FBEAE8] border border-[#E3B7B1]">
        <p class="font-body text-[13.5px] font-medium text-[#8A342B] mb-1.5">Please fix the following:</p>
        <ul class="list-disc list-inside font-body text-[13px] text-[#8A342B] space-y-0.5">
          <?php foreach ($errors as $err): ?>
            <li><?= htmlspecialchars($err) ?></li>
          <?php endforeach; ?>
        </ul>
      </div>
    <?php endif; ?>

    <form action="register.php" method="POST" enctype="multipart/form-data" class="glass-surface rounded-[26px] p-6 md:p-9 space-y-8">

      <!-- Identity -->
      <div>
        <h2 class="font-display text-xl text-[#223529] mb-4">Plant Identity</h2>
        <div class="grid sm:grid-cols-2 gap-5">
          <div>
            <label for="common_name" class="field-label field-required">Common Name</label>
            <input type="text" id="common_name" name="common_name" class="field-input" placeholder="e.g. Great Bougainvillea" value="<?= htmlspecialchars($_POST['common_name'] ?? '') ?>" required>
          </div>
          <div>
            <label for="scientific_name" class="field-label">Scientific Name</label>
            <input type="text" id="scientific_name" name="scientific_name" class="field-input" placeholder="e.g. Bougainvillea spectabilis" value="<?= htmlspecialchars($_POST['scientific_name'] ?? '') ?>">
          </div>
        </div>
      </div>

      <!-- Location & assignment -->
      <div>
        <h2 class="font-display text-xl text-[#223529] mb-4">Location &amp; Assignment</h2>
        <div class="grid sm:grid-cols-2 gap-5">
          <div>
            <label for="campus" class="field-label field-required">Campus</label>
            <input type="text" id="campus" name="campus" list="campus-list" class="field-input" placeholder="e.g. Minglanilla Campus" value="<?= htmlspecialchars($_POST['campus'] ?? '') ?>" required>
            <datalist id="campus-list">
              <?php foreach ($existingCampuses as $c): ?>
                <option value="<?= htmlspecialchars($c) ?>">
              <?php endforeach; ?>
            </datalist>
          </div>
          <div>
            <label for="assigned_unit" class="field-label">Assigned Unit</label>
            <input type="text" id="assigned_unit" name="assigned_unit" class="field-input" placeholder="e.g. IAD" value="<?= htmlspecialchars($_POST['assigned_unit'] ?? '') ?>">
          </div>
          <div class="sm:col-span-2">
            <label for="assigned_personnel" class="field-label">Assigned Caretaker</label>
            <input type="text" id="assigned_personnel" name="assigned_personnel" class="field-input" placeholder="Name of the person caring for this plant (optional)" value="<?= htmlspecialchars($_POST['assigned_personnel'] ?? '') ?>">
          </div>
        </div>
      </div>

      <!-- Story -->
      <div>
        <h2 class="font-display text-xl text-[#223529] mb-4">The Plant's Story</h2>
        <div class="space-y-5">
          <div>
            <label for="description" class="field-label">Description</label>
            <textarea id="description" name="description" rows="4" class="field-textarea" placeholder="Habit, leaves, flowers, and anything that helps someone identify it."><?= htmlspecialchars($_POST['description'] ?? '') ?></textarea>
          </div>
          <div>
            <label for="uses" class="field-label">Uses</label>
            <textarea id="uses" name="uses" rows="4" class="field-textarea" placeholder="Ornamental, culinary, medicinal, ecological — whatever applies."><?= htmlspecialchars($_POST['uses'] ?? '') ?></textarea>
          </div>
          <div>
            <label for="remarks" class="field-label">Remarks</label>
            <textarea id="remarks" name="remarks" rows="3" class="field-textarea" placeholder="Anything else worth noting (optional)."><?= htmlspecialchars($_POST['remarks'] ?? '') ?></textarea>
          </div>
        </div>
      </div>

      <!-- Photo -->
      <div>
        <h2 class="font-display text-xl text-[#223529] mb-4">Photo</h2>
        <label for="image" id="upload-drop" class="upload-drop flex flex-col items-center justify-center text-center gap-2 py-10 px-6 cursor-pointer">
          <i data-lucide="image-plus" style="width:26px;height:26px;color:#6E8F5C"></i>
          <p class="font-body text-[13.5px] text-[#223529]"><span class="font-medium text-[#2F6B4F]">Click to upload</span> or drag a photo here</p>
          <p class="font-tag text-[10px] tracking-wide uppercase text-[#8A9587]">JPG, PNG, WEBP, or GIF · up to 5MB</p>
          <p id="upload-filename" class="font-body text-[13px] text-[#2F6B4F] font-medium hidden"></p>
          <input type="file" id="image" name="image" accept="image/jpeg,image/png,image/webp,image/gif" class="hidden">
        </label>
      </div>

      <div class="flex flex-col sm:flex-row gap-3 pt-2">
        <button type="submit" class="btn-primary inline-flex items-center justify-center gap-2.5 bg-[#2F6B4F] text-white font-semibold text-[14.5px] px-7 py-4 rounded-full shadow-[0_16px_34px_-14px_rgba(47,107,79,.5)]">
          <i data-lucide="sprout" style="width:18px;height:18px"></i>
          Register Plant
        </button>
        <a href="index.php" class="inline-flex items-center justify-center gap-2 border border-[#D8D3C2] text-[#223529] font-medium text-[14.5px] px-7 py-4 rounded-full hover:border-[#2F6B4F] transition-colors">
          Cancel
        </a>
      </div>

    </form>
  </div>
</main>

<footer class="px-5 md:px-10 py-10 border-t border-[#E4E0D2] mt-10">
  <p class="max-w-3xl mx-auto font-body text-[12px] text-[#9AA69C] text-center">&copy; <span id="year"></span> Campus Plant Registry. All rights reserved.</p>
</footer>

<script>
  if (window.lucide) lucide.createIcons();
  document.getElementById('year').textContent = new Date().getFullYear();

  const fileInput   = document.getElementById('image');
  const dropZone    = document.getElementById('upload-drop');
  const filenameTag = document.getElementById('upload-filename');

  function showFilename(){
    if (fileInput.files && fileInput.files[0]) {
      filenameTag.textContent = fileInput.files[0].name;
      filenameTag.classList.remove('hidden');
    } else {
      filenameTag.classList.add('hidden');
    }
  }
  fileInput.addEventListener('change', showFilename);

  ['dragenter','dragover'].forEach(evt => {
    dropZone.addEventListener(evt, (e) => { e.preventDefault(); dropZone.classList.add('drag-over'); });
  });
  ['dragleave','drop'].forEach(evt => {
    dropZone.addEventListener(evt, (e) => { e.preventDefault(); dropZone.classList.remove('drag-over'); });
  });
  dropZone.addEventListener('drop', (e) => {
    if (e.dataTransfer.files && e.dataTransfer.files[0]) {
      fileInput.files = e.dataTransfer.files;
      showFilename();
    }
  });
</script>

</body>
</html>