<?php
require_once __DIR__ . '/config.php';

if (($_SESSION['role'] ?? '') !== 'agent') {
    header('Location: index.php');
    exit();
}

$page_title = 'Agent Dashboard';
$current_page = 'agent.php';
require 'header.php';
?>
<style>
.agent-dashboard-hero{position:relative;overflow:hidden;display:grid;grid-template-columns:1.15fr .85fr;gap:28px;align-items:center;margin-bottom:28px;padding:34px;border-radius:18px;background:linear-gradient(110deg,rgba(16,42,67,.97),rgba(23,74,99,.86)),url('../assets/images/hero_bg_2.jpg') center/cover;color:#fff;box-shadow:0 18px 36px rgba(16,42,67,.12)}
.agent-dashboard-hero h1{margin:8px 0 10px;color:#fff;font:700 36px/1.1 'Playfair Display',serif}.agent-dashboard-hero p{max-width:500px;margin:0;color:rgba(255,255,255,.76);line-height:1.65;font-size:14px}.agent-dashboard-kicker{color:#f0c978;font-size:11px;font-weight:800;letter-spacing:1.5px;text-transform:uppercase}.agent-dashboard-art{min-height:180px;border:1px solid rgba(255,255,255,.28);border-radius:14px;background:linear-gradient(145deg,rgba(16,42,67,.08),rgba(16,42,67,.58)),url('../assets/images/hero_bg_3.jpg') center/cover}.agent-action-grid{display:grid;grid-template-columns:repeat(3,1fr);gap:20px}.agent-action-card{display:flex;min-height:170px;flex-direction:column;justify-content:space-between;padding:24px;border:1px solid #dfeae8;border-radius:14px;background:#fff;box-shadow:0 10px 24px rgba(16,42,67,.05);transition:.25s ease}.agent-action-card:hover{transform:translateY(-4px);box-shadow:0 18px 32px rgba(16,42,67,.1)}.agent-action-icon{display:grid;width:42px;height:42px;place-items:center;border-radius:11px;background:#e8f6f4;color:#207a83;font-size:18px}.agent-action-card h2{margin:18px 0 6px;color:#102a43;font:700 21px 'Playfair Display',serif}.agent-action-card p{margin:0;color:#718492;font-size:13px;line-height:1.5}.agent-action-link{display:flex;align-items:center;gap:7px;margin-top:20px;color:#238b8d;font-size:12px;font-weight:800}.agent-action-link i{transition:transform .2s ease}.agent-action-card:hover .agent-action-link i{transform:translateX(4px)}
@media(max-width:850px){.agent-dashboard-hero{grid-template-columns:1fr}.agent-dashboard-art{min-height:150px}.agent-action-grid{grid-template-columns:1fr 1fr}}@media(max-width:560px){.agent-dashboard-hero{padding:25px}.agent-dashboard-hero h1{font-size:30px}.agent-action-grid{grid-template-columns:1fr}}
</style>

<div class="mb-4">
    <div class="eyebrow">Agent workspace</div>
    <h1 class="page-title">Welcome, <?= e($_SESSION['name'] ?? 'Agent') ?></h1>
    <div class="muted">Manage your property presentation from one focused workspace.</div>
</div>

<section class="agent-dashboard-hero">
    <div>
        <span class="agent-dashboard-kicker">Your listing studio</span>
        <h1>Turn every address into a strong first impression.</h1>
        <p>Create complete listings with clear details, beautiful images, and the information clients need to move forward.</p>
    </div>
    <div class="agent-dashboard-art" role="img" aria-label="Modern residential property"></div>
</section>

<section class="agent-action-grid" aria-label="Agent actions">
    <a href="addproperty.php" class="agent-action-card">
        <span class="agent-action-icon"><i class="bi bi-house-add-fill"></i></span>
        <div><h2>Add a property</h2><p>Start a new listing and complete its details step by step.</p></div>
        <span class="agent-action-link">Start listing <i class="bi bi-arrow-right"></i></span>
    </a>
    <a href="../profile.php" class="agent-action-card">
        <span class="agent-action-icon"><i class="bi bi-person-badge-fill"></i></span>
        <div><h2>Polish your profile</h2><p>Keep your contact information and professional identity current.</p></div>
        <span class="agent-action-link">Edit profile <i class="bi bi-arrow-right"></i></span>
    </a>
    <a href="../favourites.php" class="agent-action-card">
        <span class="agent-action-icon"><i class="bi bi-heart-fill"></i></span>
        <div><h2>Saved properties</h2><p>Review properties you have saved while exploring the market.</p></div>
        <span class="agent-action-link">View saved <i class="bi bi-arrow-right"></i></span>
    </a>
</section>

<?php require 'footer.php'; ?>
