<?php
require_once __DIR__ . '/../includes/auth_super.php';
require_once __DIR__ . '/../config/db.php';
$pageTitle = "Announcements";
include __DIR__ . '/../includes/header_admin.php';

$announcements = $pdo->query("
    SELECT a.id, a.title, a.body, a.created_at, ad.full_name AS author
    FROM announcements a
    LEFT JOIN admins ad ON ad.id = a.created_by
    ORDER BY a.created_at DESC
")->fetchAll();
?>

<div class="panel">
    <div class="panel-header">
        <div>
            <h1>Announcements</h1>
            <div class="sub">Shown on the public homepage, most recent first.</div>
        </div>
    </div>

    <?php if (isset($_GET['done'])): ?>
        <div class="alert alert-success">✅ Done.</div>
    <?php elseif (isset($_GET['error'])): ?>
        <div class="alert alert-error">⚠️ <?php echo htmlspecialchars($_GET['error']); ?></div>
    <?php endif; ?>

    <form action="add_announcement.php" method="POST" class="form-grid">
        <div class="field full">
            <label>Title <span class="required">*</span></label>
            <input type="text" name="title" required placeholder="e.g. Special Sunday Service Next Week">
        </div>
        <div class="field full">
            <label>Message <span class="required">*</span></label>
            <textarea name="body" rows="4" required placeholder="Details of the announcement..."></textarea>
        </div>
        <div class="field full">
            <button type="submit" class="btn btn-primary">+ Post Announcement</button>
        </div>
    </form>
</div>

<div class="panel">
    <div class="panel-header"><h2>All Announcements</h2></div>
    <?php if (!$announcements): ?>
        <div class="empty-state"><div class="glyph">📢</div>No announcements posted yet.</div>
    <?php else: ?>
        <?php foreach ($announcements as $a): ?>
            <div style="border-bottom:1px solid var(--line); padding:1rem 0; display:flex; justify-content:space-between; gap:1rem; align-items:start;">
                <div>
                    <div style="font-weight:600; color:var(--wine);"><?php echo htmlspecialchars($a['title']); ?></div>
                    <div style="font-size:.85rem; color:var(--text-mute); margin:.3rem 0;"><?php echo nl2br(htmlspecialchars($a['body'])); ?></div>
                    <div style="font-size:.74rem; color:var(--text-mute); font-family:'IBM Plex Mono', monospace;">
                        <?php echo date('F j, Y', strtotime($a['created_at'])); ?><?php echo $a['author'] ? ' · ' . htmlspecialchars($a['author']) : ''; ?>
                    </div>
                </div>
                <form action="delete_announcement.php" method="POST" onsubmit="return confirm('Delete this announcement?');">
                    <input type="hidden" name="id" value="<?php echo $a['id']; ?>">
                    <button type="submit" class="btn btn-danger btn-sm">Delete</button>
                </form>
            </div>
        <?php endforeach; ?>
    <?php endif; ?>
</div>

<?php include __DIR__ . '/../includes/footer.php'; ?>
