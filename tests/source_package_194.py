"""Regressão de empacotamento: mesmo com o acervo no servidor, o fonte nunca o inclui."""
import runpy
from pathlib import Path
from tempfile import TemporaryDirectory
from zipfile import ZipFile
import subprocess
import sys
ROOT=Path(__file__).resolve().parents[1]
module=runpy.run_path(str(ROOT/'tools/build_source_package.py'))
archive=ROOT/module['CSF_ARCHIVE']
assert not module['allowed'](archive)
assert module['MAX_SOURCE_FILE_BYTES']==10*1024*1024
if archive.exists():
    assert archive.stat().st_size>module['MAX_SOURCE_FILE_BYTES']
    try:module['validate']([ROOT/name for name in module['ZIP_TEST_FIXTURES']]+[archive])
    except ValueError:pass
    else:raise AssertionError('Acervo privado foi aceito na validação')
with TemporaryDirectory() as td:
    zip_path=Path(td)/'source.zip'
    subprocess.run([sys.executable,str(ROOT/'tools/build_source_package.py'),'--output',str(zip_path)],check=True)
    with ZipFile(zip_path) as z:
        assert z.testzip() is None
        assert module['CSF_ARCHIVE'] not in z.namelist()
        assert all(not n.startswith('storage/') or n.endswith('/.gitkeep') for n in z.namelist())
        assert max(i.file_size for i in z.infolist())<=module['MAX_SOURCE_FILE_BYTES']
        assert 'app/csf.php' in z.namelist() and 'app/csf_gallery.php' in z.namelist()
        assert 'app/csf_portability.php' in z.namelist()
print('Fonte limpo: acervo privado excluído por padrão; integração preservada.')
