<?php
require_once 'config/session.php';
require_once 'config/db.php';

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit;
}

if (isset($_GET['action']) && $_GET['action'] === 'delete' && isset($_GET['id'])) {
    require_once 'event_api/event_handler.php';
    exit;
}

$page    = $_GET['page'] ?? 'dashboard';
$error   = $_GET['error'] ?? '';
$success = $_GET['success'] ?? '';
$editData = null;
if ($page === 'event' && isset($_GET['edit'])) {
    $editId = (int) $_GET['edit'];
    $stmt   = $conn->prepare("SELECT * FROM event WHERE id = ?");
    $stmt->bind_param("i", $editId);
    $stmt->execute();
    $editData = $stmt->get_result()->fetch_assoc();
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Dashboard - SmartSociety</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="assets/css/style.css" />
    <script src="assets/js/dashboard.js"></script>
</head>
<body class="font-body bg-dark-bg text-dark-text min-h-screen">

<div class="flex">
    <aside class="w-64 bg-card-bg-dark min-h-screen p-6 sticky top-0 flex-shrink-0" style="border-right: 1px solid #3D3835">
        <div class="mb-10">
            <h1 class="font-title text-xl" style="color:#B45309">SmartSociety</h1>
            <p class="text-xs text-gray-500 mt-1">Admin Panel</p>
        </div>

        <nav class="space-y-1">
            <a href="?page=dashboard"
               class="sidebar-link <?= $page === 'dashboard' ? 'active' : '' ?>">
                <svg class="w-4 h-4 flex-shrink-0" fill="currentColor" viewBox="0 0 20 20">
                    <path d="M10.707 2.293a1 1 0 00-1.414 0l-7 7a1 1 0 001.414 1.414L4 10.414V17a1 1 0 001 1h2a1 1 0 001-1v-2a1 1 0 011-1h2a1 1 0 011 1v2a1 1 0 001 1h2a1 1 0 001-1v-6.586l.293.293a1 1 0 001.414-1.414l-7-7z"></path>
                </svg>
                <span>Dashboard</span>
            </a>

            <a href="?page=event"
               class="sidebar-link <?= $page === 'event' ? 'active' : '' ?>">
                <svg class="w-4 h-4 flex-shrink-0" fill="currentColor" viewBox="0 0 20 20">
                    <path fill-rule="evenodd" d="M6 2a1 1 0 00-1 1v1H4a2 2 0 00-2 2v10a2 2 0 002 2h12a2 2 0 002-2V6a2 2 0 00-2-2h-1V3a1 1 0 10-2 0v1H7V3a1 1 0 00-1-1zm0 5a1 1 0 000 2h8a1 1 0 100-2H6z" clip-rule="evenodd"></path>
                </svg>
                <span>Manajemen Event</span>
            </a>

            <hr class="border-gray-700 my-3" />

            <p class="text-xs text-gray-600 uppercase tracking-widest px-3 mb-1">Lainnya</p>

            <a href="#" class="sidebar-link text-gray-600 cursor-not-allowed">
                <svg class="w-4 h-4 flex-shrink-0" fill="currentColor" viewBox="0 0 20 20">
                    <path d="M9 6a3 3 0 11-6 0 3 3 0 016 0zM17 6a3 3 0 11-6 0 3 3 0 016 0zM12.93 17c.046-.327.07-.66.07-1a6.97 6.97 0 00-1.5-4.33A5 5 0 0119 16v1h-6.07zM6 11a5 5 0 015 5v1H1v-1a5 5 0 015-5z"></path>
                </svg>
                <span>User &amp; Role <span class="text-xs text-gray-600">(segera)</span></span>
            </a>

            <a href="#" class="sidebar-link text-gray-600 cursor-not-allowed">
                <svg class="w-4 h-4 flex-shrink-0" fill="currentColor" viewBox="0 0 20 20">
                    <path d="M4 4a2 2 0 00-2 2v4a2 2 0 002 2V6h10a2 2 0 00-2-2H4zm2 6a2 2 0 012-2h8a2 2 0 012 2v4a2 2 0 01-2 2H8a2 2 0 01-2-2v-4zm6 4a2 2 0 100-4 2 2 0 000 4z"></path>
                </svg>
                <span>Finance <span class="text-xs text-gray-600">(segera)</span></span>
            </a>
        </nav>

        <div class="absolute bottom-6 left-0 w-64 px-6">
            <div class="flex items-center gap-3 p-3 rounded-lg" style="background:#3D3835">
                <div class="w-8 h-8 rounded-full flex items-center justify-center text-xs font-bold" style="background:#B45309">
                    <?= strtoupper(substr($_SESSION['username'], 0, 1)) ?>
                </div>
                <div class="overflow-hidden">
                    <p class="text-sm font-medium text-gray-200 truncate"><?= htmlspecialchars($_SESSION['username']) ?></p>
                    <p class="text-xs text-gray-500 capitalize"><?= htmlspecialchars($_SESSION['role']) ?></p>
                </div>
                <a href="auth/logout.php" class="ml-auto text-gray-500 hover:text-red-400 transition" title="Keluar">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"></path>
                    </svg>
                </a>
            </div>
        </div>
    </aside>
    <main class="flex-1 p-8 overflow-auto">
        <?php if ($error): ?>
            <div class="alert alert-error mb-6" id="flash-alert"><?= htmlspecialchars(urldecode($error)) ?></div>
        <?php endif; ?>
        <?php if ($success): ?>
            <div class="alert alert-success mb-6" id="flash-alert"><?= htmlspecialchars(urldecode($success)) ?></div>
        <?php endif; ?>

        <?php if ($page === 'dashboard'): ?>


        <div class="mb-8">
            <h1 class="font-title text-3xl text-gray-100">Dashboard Overview</h1>
            <p class="text-gray-500 text-sm mt-1">Selamat datang kembali, <?= htmlspecialchars($_SESSION['username']) ?></p>
        </div>


        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-5 mb-8">

            <?php
            $totalAktif  = $conn->query("SELECT COUNT(*) as c FROM event WHERE status='Aktif'")->fetch_assoc()['c'];
            $totalDraft  = $conn->query("SELECT COUNT(*) as c FROM event WHERE status='Draft'")->fetch_assoc()['c'];
            $totalSelesai = $conn->query("SELECT COUNT(*) as c FROM event WHERE status='Selesai'")->fetch_assoc()['c'];
            $totalSemua  = $conn->query("SELECT COUNT(*) as c FROM event")->fetch_assoc()['c'];
            $totalUser   = $conn->query("SELECT COUNT(*) as c FROM users")->fetch_assoc()['c'];
            ?>

            <div class="bg-card-bg-dark p-5 rounded-xl" style="border-left: 4px solid #B45309">
                <p class="text-xs text-gray-500 uppercase tracking-wider">Total Event</p>
                <p class="text-4xl font-bold text-gray-100 mt-2"><?= $totalSemua ?></p>
                <p class="text-xs text-gray-600 mt-1">Semua event terdaftar</p>
            </div>

            <div class="bg-card-bg-dark p-5 rounded-xl" style="border-left: 4px solid #22C55E">
                <p class="text-xs text-gray-500 uppercase tracking-wider">Event Aktif</p>
                <p class="text-4xl font-bold text-gray-100 mt-2"><?= $totalAktif ?></p>
                <p class="text-xs text-gray-600 mt-1">Sedang berlangsung</p>
            </div>

            <div class="bg-card-bg-dark p-5 rounded-xl" style="border-left: 4px solid #EAB308">
                <p class="text-xs text-gray-500 uppercase tracking-wider">Menunggu Approval</p>
                <p class="text-4xl font-bold text-gray-100 mt-2"><?= $totalDraft ?></p>
                <p class="text-xs text-gray-600 mt-1">Status draft</p>
            </div>

            <div class="bg-card-bg-dark p-5 rounded-xl" style="border-left: 4px solid #3B82F6">
                <p class="text-xs text-gray-500 uppercase tracking-wider">Total Pengguna</p>
                <p class="text-4xl font-bold text-gray-100 mt-2"><?= $totalUser ?></p>
                <p class="text-xs text-gray-600 mt-1">Terdaftar di sistem</p>
            </div>
        </div>


        <div class="bg-card-bg-dark rounded-xl p-6" style="border: 1px solid #3D3835">
            <div class="flex items-center justify-between mb-5">
                <h2 class="font-title text-xl text-gray-100">Event Terbaru</h2>
                <a href="?page=event" style="color:#B45309" class="text-sm hover:underline">Lihat semua</a>
            </div>

            <div class="overflow-x-auto">
                <table>
                    <thead>
                        <tr style="border-bottom: 1px solid #3D3835">
                            <th class="pb-3 text-left text-xs text-gray-500 uppercase tracking-wider pr-4">Judul Event</th>
                            <th class="pb-3 text-left text-xs text-gray-500 uppercase tracking-wider pr-4">Penyelenggara</th>
                            <th class="pb-3 text-left text-xs text-gray-500 uppercase tracking-wider pr-4">Tanggal</th>
                            <th class="pb-3 text-left text-xs text-gray-500 uppercase tracking-wider pr-4">Status</th>
                            <th class="pb-3 text-right text-xs text-gray-500 uppercase tracking-wider">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                    <?php
                    $result = $conn->query("SELECT * FROM event ORDER BY id DESC LIMIT 5");
                    if ($result->num_rows === 0):
                    ?>
                        <tr>
                            <td colspan="5" class="py-8 text-center text-gray-600 text-sm">Belum ada event tersimpan</td>
                        </tr>
                    <?php else: while ($row = $result->fetch_assoc()):
                        $badgeClass = match($row['status']) {
                            'Aktif'   => 'badge-aktif',
                            'Draft'   => 'badge-draft',
                            default   => 'badge-selesai',
                        };
                    ?>
                        <tr style="border-bottom: 1px solid #3D3835">
                            <td class="py-4 pr-4 text-sm text-gray-200"><?= htmlspecialchars($row['title']) ?></td>
                            <td class="py-4 pr-4 text-sm text-gray-400"><?= htmlspecialchars($row['organizer']) ?></td>
                            <td class="py-4 pr-4 text-sm text-gray-400"><?= date('d M Y', strtotime($row['date'])) ?></td>
                            <td class="py-4 pr-4">
                                <span class="badge <?= $badgeClass ?>"><?= $row['status'] ?></span>
                            </td>
                            <td class="py-4 text-right">
                                <a href="?page=event&delete=<?= $row['id'] ?>"
                                   onclick="return confirm('Hapus event ini?')"
                                   class="text-xs text-red-400 hover:text-red-300">Hapus</a>
                            </td>
                        </tr>
                    <?php endwhile; endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
        <div class="mt-6 bg-card-bg-dark rounded-xl p-5" style="border: 1px solid #3D3835">
            <h3 class="text-sm font-semibold text-gray-400 mb-3 uppercase tracking-wider">Informasi Sesi Aktif</h3>
            <div class="grid grid-cols-2 md:grid-cols-4 gap-4 text-sm">
                <div>
                    <p class="text-gray-600 text-xs">User ID</p>
                    <p class="text-gray-300"><?= $_SESSION['user_id'] ?></p>
                </div>
                <div>
                    <p class="text-gray-600 text-xs">Username</p>
                    <p class="text-gray-300"><?= htmlspecialchars($_SESSION['username']) ?></p>
                </div>
                <div>
                    <p class="text-gray-600 text-xs">Email</p>
                    <p class="text-gray-300"><?= htmlspecialchars($_SESSION['email']) ?></p>
                </div>
                <div>
                    <p class="text-gray-600 text-xs">Role</p>
                    <p class="text-gray-300 capitalize"><?= htmlspecialchars($_SESSION['role']) ?></p>
                </div>
            </div>
        </div>

        <?php elseif ($page === 'event'): ?>
        <?php
        if (isset($_GET['delete'])) {
            $delId = (int) $_GET['delete'];
            $oldQ = $conn->prepare("SELECT image FROM event WHERE id = ?");
            $oldQ->bind_param("i", $delId);
            $oldQ->execute();
            $oldRow = $oldQ->get_result()->fetch_assoc();
            if ($oldRow && $oldRow['image'] && file_exists('uploads/' . $oldRow['image'])) {
                unlink('uploads/' . $oldRow['image']);
            }
            $delStmt = $conn->prepare("DELETE FROM event WHERE id = ?");
            $delStmt->bind_param("i", $delId);
            $delStmt->execute();
            header("Location: ?page=event&success=Event+berhasil+dihapus");
            exit;
        }
        ?>

        <div class="flex items-center justify-between mb-8">
            <div>
                <h1 class="font-title text-3xl text-gray-100">Manajemen Event</h1>
                <p class="text-gray-500 text-sm mt-1">Kelola data event: tambah, ubah, dan hapus</p>
            </div>
            <button
                onclick="openModal('create')"
                class="flex items-center gap-2 text-white px-5 py-2.5 rounded-lg text-sm font-medium transition"
                style="background:#B45309"
                onmouseover="this.style.background='#92400E'"
                onmouseout="this.style.background='#B45309'"
            >
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"></path>
                </svg>
                Tambah Event
            </button>
        </div>

        <div class="bg-card-bg-dark rounded-xl p-6" style="border: 1px solid #3D3835">
            <div class="overflow-x-auto">
                <table>
                    <thead>
                        <tr style="border-bottom: 1px solid #3D3835">
                            <th class="pb-3 text-left text-xs text-gray-500 uppercase tracking-wider pr-4 w-12">No</th>
                            <th class="pb-3 text-left text-xs text-gray-500 uppercase tracking-wider pr-4">Gambar</th>
                            <th class="pb-3 text-left text-xs text-gray-500 uppercase tracking-wider pr-4">Judul Event</th>
                            <th class="pb-3 text-left text-xs text-gray-500 uppercase tracking-wider pr-4">Penyelenggara</th>
                            <th class="pb-3 text-left text-xs text-gray-500 uppercase tracking-wider pr-4">Tanggal</th>
                            <th class="pb-3 text-left text-xs text-gray-500 uppercase tracking-wider pr-4">Status</th>
                            <th class="pb-3 text-right text-xs text-gray-500 uppercase tracking-wider">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                    <?php
                    $events = $conn->query("SELECT * FROM event ORDER BY id DESC");
                    if ($events->num_rows === 0):
                    ?>
                        <tr>
                            <td colspan="7" class="py-12 text-center text-gray-600">
                                <p class="text-sm">Belum ada event. Klik "Tambah Event" untuk memulai.</p>
                            </td>
                        </tr>
                    <?php else: $no = 1; while ($row = $events->fetch_assoc()):
                        $badgeClass = match($row['status']) {
                            'Aktif'   => 'badge-aktif',
                            'Draft'   => 'badge-draft',
                            default   => 'badge-selesai',
                        };
                      
                        $jsTitle     = addslashes($row['title']);
                        $jsDate      = $row['date'];
                        $jsOrg       = addslashes($row['organizer']);
                        $jsStatus    = $row['status'];
                        $jsImage     = $row['image'] ?? '';
                    ?>
                        <tr style="border-bottom: 1px solid #2D2927">
                            <td class="py-4 pr-4 text-sm text-gray-500"><?= $no++ ?></td>
                            <td class="py-4 pr-4">
                                <?php if ($row['image']): ?>
                                    <img src="uploads/<?= htmlspecialchars($row['image']) ?>"
                                         alt="Event"
                                         class="w-12 h-12 object-cover rounded-md"
                                         style="border: 1px solid #3D3835" />
                                <?php else: ?>
                                    <div class="w-12 h-12 rounded-md flex items-center justify-center text-gray-600 text-xs" style="background:#3D3835">
                                        Kosong
                                    </div>
                                <?php endif; ?>
                            </td>
                            <td class="py-4 pr-4 text-sm text-gray-200 font-medium"><?= htmlspecialchars($row['title']) ?></td>
                            <td class="py-4 pr-4 text-sm text-gray-400"><?= htmlspecialchars($row['organizer']) ?></td>
                            <td class="py-4 pr-4 text-sm text-gray-400"><?= date('d M Y', strtotime($row['date'])) ?></td>
                            <td class="py-4 pr-4">
                                <span class="badge <?= $badgeClass ?>"><?= $row['status'] ?></span>
                            </td>
                            <td class="py-4 text-right">
                                <div class="flex items-center justify-end gap-3">
                                    <button
                                        onclick="openModal('edit', {id:<?= $row['id'] ?>,title:'<?= $jsTitle ?>',date:'<?= $jsDate ?>',organizer:'<?= $jsOrg ?>',status:'<?= $jsStatus ?>',image:'<?= $jsImage ?>'})"
                                        style="color:#B45309"
                                        class="text-xs hover:underline"
                                    >Edit</button>
                                    <span class="text-gray-700">|</span>
                                    <a href="?page=event&delete=<?= $row['id'] ?>"
                                       onclick="return confirm('Yakin hapus event \'<?= $jsTitle ?>\'?')"
                                       class="text-xs text-red-400 hover:text-red-300">Hapus</a>
                                </div>
                            </td>
                        </tr>
                    <?php endwhile; endif; ?>
                    </tbody>
                </table>
            </div>
        </div>

        <div id="modal" class="modal-overlay hidden">
            <div class="modal-box">
                <div class="flex items-center justify-between mb-6">
                    <h3 id="modal-title" class="font-title text-xl text-gray-100">Tambah Event Baru</h3>
                    <button onclick="closeModal()" class="text-gray-500 hover:text-gray-300">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
                        </svg>
                    </button>
                </div>

                <form id="event-form" method="POST" action="event_api/event_handler.php" enctype="multipart/form-data">
                    <input type="hidden" name="mode" id="form-mode" value="create" />
                    <input type="hidden" name="event_id" id="form-event-id" />

                    <div class="mb-4">
                        <label class="block text-sm text-gray-400 mb-1">Judul Event <span class="text-red-400">*</span></label>
                        <input type="text" id="form-title" name="title" class="input-dark" placeholder="Nama acara" required />
                    </div>

                    <div class="grid grid-cols-2 gap-4 mb-4">
                        <div>
                            <label class="block text-sm text-gray-400 mb-1">Tanggal <span class="text-red-400">*</span></label>
                            <input type="date" id="form-date" name="date" class="input-dark" required />
                        </div>
                        <div>
                            <label class="block text-sm text-gray-400 mb-1">Status</label>
                            <select id="form-status" name="status" class="input-dark">
                                <option value="Aktif">Aktif</option>
                                <option value="Draft">Draft</option>
                                <option value="Selesai">Selesai</option>
                            </select>
                        </div>
                    </div>

                    <div class="mb-4">
                        <label class="block text-sm text-gray-400 mb-1">Penyelenggara <span class="text-red-400">*</span></label>
                        <input type="text" id="form-organizer" name="organizer" class="input-dark" placeholder="Nama penyelenggara" required />
                    </div>

                    <div class="mb-6">
                        <label class="block text-sm text-gray-400 mb-1">Gambar Event</label>
                        <input
                            type="file"
                            name="image"
                            accept="image/*"
                            class="input-dark text-gray-400 cursor-pointer"
                            style="padding: 0.5rem"
                            onchange="previewImage(this)"
                        />
                        <img id="image-preview" src="" alt="Preview gambar" />
                        <p class="text-xs text-gray-600 mt-1">Format: JPG, PNG, WEBP, GIF. Maks 3MB.</p>
                    </div>

                    <button
                        type="submit"
                        id="modal-submit-btn"
                        class="w-full text-white font-semibold py-3 rounded-lg transition"
                        style="background:#B45309"
                        onmouseover="this.style.background='#92400E'"
                        onmouseout="this.style.background='#B45309'"
                    >
                        Simpan Event
                    </button>
                </form>
            </div>
        </div>

        <?php
        if ($editData):
        ?>
        <script>
            window.addEventListener("DOMContentLoaded", function () {
                openModal('edit', {
                    id: <?= $editData['id'] ?>,
                    title: '<?= addslashes($editData['title']) ?>',
                    date: '<?= $editData['date'] ?>',
                    organizer: '<?= addslashes($editData['organizer']) ?>',
                    status: '<?= $editData['status'] ?>',
                    image: '<?= $editData['image'] ?? '' ?>'
                });
            });
        </script>
        <?php endif; ?>

        <?php endif; ?>

    </main>
</div>

</body>
</html>
