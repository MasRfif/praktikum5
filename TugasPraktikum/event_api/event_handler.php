<?php
require_once '../config/session.php';
require_once '../config/db.php';

if (!isset($_SESSION['user_id'])) {
    header("Location: ../login.php");
    exit;
}
$action = $_POST['action'] ?? $_GET['action'] ?? '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $mode       = $_POST['mode'] ?? 'create';
    $title      = trim($_POST['title'] ?? '');
    $date       = $_POST['date'] ?? '';
    $organizer  = trim($_POST['organizer'] ?? '');
    $status     = $_POST['status'] ?? 'Draft';

    if (empty($title) || empty($date) || empty($organizer)) {
        header("Location: ../admin_dashboard.php?page=event&error=Isi+semua+field+wajib");
        exit;
    }

    $imageName = null;

    if (isset($_FILES['image']) && $_FILES['image']['error'] === UPLOAD_ERR_OK) {
        $uploadDir    = __DIR__ . '/../uploads/';
        $originalName = basename($_FILES['image']['name']);
        $ext          = strtolower(pathinfo($originalName, PATHINFO_EXTENSION));
        $allowed      = ['jpg', 'jpeg', 'png', 'webp', 'gif'];

        if (!in_array($ext, $allowed)) {
            header("Location: ../admin_dashboard.php?page=event&error=Format+gambar+tidak+didukung");
            exit;
        }

        if ($_FILES['image']['size'] > 3 * 1024 * 1024) {
            header("Location: ../admin_dashboard.php?page=event&error=Ukuran+gambar+maksimal+3MB");
            exit;
        }
        $check = getimagesize($_FILES['image']['tmp_name']);
        if ($check === false) {
            header("Location: ../admin_dashboard.php?page=event&error=File+bukan+gambar+valid");
            exit;
        }
        $imageName = uniqid('event_', true) . '.' . $ext;

        if (!move_uploaded_file($_FILES['image']['tmp_name'], $uploadDir . $imageName)) {
            header("Location: ../admin_dashboard.php?page=event&error=Gagal+menyimpan+gambar");
            exit;
        }
    }

    if ($mode === 'edit') {
        $id = (int) ($_POST['event_id'] ?? 0);

        if ($imageName) {
    
            $old = $conn->prepare("SELECT image FROM event WHERE id = ?");
            $old->bind_param("i", $id);
            $old->execute();
            $oldRow = $old->get_result()->fetch_assoc();
            if ($oldRow && $oldRow['image'] && file_exists(__DIR__ . '/../uploads/' . $oldRow['image'])) {
                unlink(__DIR__ . '/../uploads/' . $oldRow['image']);
            }

            $stmt = $conn->prepare("UPDATE event SET title=?, date=?, organizer=?, status=?, image=? WHERE id=?");
            $stmt->bind_param("sssssi", $title, $date, $organizer, $status, $imageName, $id);
        } else {
            $stmt = $conn->prepare("UPDATE event SET title=?, date=?, organizer=?, status=? WHERE id=?");
            $stmt->bind_param("ssssi", $title, $date, $organizer, $status, $id);
        }

        $stmt->execute();
        header("Location: ../admin_dashboard.php?page=event&success=Event+berhasil+diperbarui");

    } else {
        $stmt = $conn->prepare("INSERT INTO event (title, date, organizer, status, image) VALUES (?, ?, ?, ?, ?)");
        $stmt->bind_param("sssss", $title, $date, $organizer, $status, $imageName);
        $stmt->execute();
        header("Location: ../admin_dashboard.php?page=event&success=Event+berhasil+ditambahkan");
    }

    exit;
}

if ($action === 'delete' && isset($_GET['id'])) {
    $id = (int) $_GET['id'];

    $old = $conn->prepare("SELECT image FROM event WHERE id = ?");
    $old->bind_param("i", $id);
    $old->execute();
    $oldRow = $old->get_result()->fetch_assoc();
    if ($oldRow && $oldRow['image'] && file_exists(__DIR__ . '/../uploads/' . $oldRow['image'])) {
        unlink(__DIR__ . '/../uploads/' . $oldRow['image']);
    }

    $stmt = $conn->prepare("DELETE FROM event WHERE id = ?");
    $stmt->bind_param("i", $id);
    $stmt->execute();

    header("Location: ../admin_dashboard.php?page=event&success=Event+berhasil+dihapus");
    exit;
}

header("Location: ../admin_dashboard.php");
exit;
