from pathlib import Path
ROOT=Path(__file__).resolve().parents[1]
route=(ROOT/'public/csf.php').read_text()
assert route.index("if(!$fresh||!$fresh['active']") < route.index("$export=$_GET['export']") < route.index("if(igua_csf_state($db)!=='private')")
assert 'hash_update_stream' in route and 'hash_equals($manifest' in route and 'fpassthru($stream)' in route
assert 'Content-Disposition: attachment' in route
assert 'Cache-Control: private, no-store' in route
logic=(ROOT/'app/csf_portability.php').read_text()
assert 'IGUA_CSF_REVIEW_LIMIT=2097152' in logic and 'archive_sha256' in logic
assert 'beginTransaction()' in logic and 'rollBack()' in logic and 'FOR UPDATE' in logic
assert 'if($exists!==false){$preserved++;continue;}' in logic
assert 'INSERT INTO settings (name,value) VALUES (?,?)' in logic
assert 'ON DUPLICATE KEY UPDATE' not in logic
admin=(ROOT/'public/admin.php').read_text()
assert "'csf_restore'=>'manage_settings'" in admin and "'csf_restore','csf_gallery','csf_review','legal_apps'" in admin
assert "'csf_restore'=>'csf'" in (ROOT/'app/admin_controllers/post_routes.php').read_text()
panel=(ROOT/'app/admin_views/routes/csf_card.php').read_text()
assert 'export=archive' in panel and 'export=reviews' in panel and "admin_link('csf_restore')" in panel
assert 'csrf_field()' in panel and 'review_backup' in panel
print('Contratos de portabilidade, acesso, integridade e importação não destrutiva: OK')
