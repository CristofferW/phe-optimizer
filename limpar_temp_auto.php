<?php
// ==== CONFIG EM HORAS ====
$BASE_DIR                 = __DIR__ . '/temp';
$RETENCAO_ARQUIVOS_HORAS = 6;   // apaga arquivos soltos em /temp com + de 6h
$RETENCAO_BUILDS_HORAS   = 6;   // apaga builds em /temp/builds com + de 6h
$HABILITAR_LOG           = true;
$LOG_TAMANHO_MAX         = 524288; // 512 KB

if (!function_exists('str_starts_with')) {
  function str_starts_with($h,$n){return (string)$n!==''?strncmp($h,$n,strlen($n))===0:($h!==null);}
}

if (!is_dir($BASE_DIR)) { return; }
$AGORA = time();
$PROTEGIDOS = ['.', '..', 'header.bat', 'footer.bat', 'cleanup.log', 'cleanup.log.1', 'builds'];

function log_msg($m){global $HABILITAR_LOG,$BASE_DIR,$LOG_TAMANHO_MAX;
  if(!$HABILITAR_LOG) return;
  $log=$BASE_DIR.'/cleanup.log';
  if(file_exists($log) && filesize($log)>$LOG_TAMANHO_MAX){@copy($log,$BASE_DIR.'/cleanup.log.1');@file_put_contents($log,"");}
  @file_put_contents($log,'['.date('Y-m-d H:i:s')."] $m\n",FILE_APPEND);
}
function abaixoDe($p,$b){$rp=realpath($p);$rb=realpath($b);return($rp!==false&&$rb!==false&&str_starts_with($rp,$rb));}
function apagarSeAntigo($caminho,$horas,$agora){
  if(!file_exists($caminho)) return 0;
  $mt=@filemtime($caminho); if($mt===false) return 0;
  if(($agora-$mt) > ($horas*3600)){
    if(is_file($caminho)){ if(@unlink($caminho)){log_msg("DEL FILE: ".basename($caminho)); return 1;} else {log_msg("FAIL DEL FILE: ".basename($caminho));} }
    else { // dir
      $rii=new RecursiveIteratorIterator(new RecursiveDirectoryIterator($caminho,FilesystemIterator::SKIP_DOTS),RecursiveIteratorIterator::CHILD_FIRST);
      foreach($rii as $f){ $f->isDir()?@rmdir($f->getPathname()):@unlink($f->getPathname()); }
      if(@rmdir($caminho)){log_msg("DEL DIR: ".basename($caminho)); return 1;}
    }
  }
  return 0;
}

// /temp (exceto protegidos e builds)
$excluidos=0;
foreach (@scandir($BASE_DIR)?:[] as $item){
  if(in_array($item,$PROTEGIDOS,true)) continue;
  $c=$BASE_DIR.'/'.$item;
  if(!abaixoDe($c,$BASE_DIR)) continue;
  $excluidos+=apagarSeAntigo($c,$RETENCAO_ARQUIVOS_HORAS,$AGORA);
}

// /temp/builds
$builds=$BASE_DIR.'/builds';
if(is_dir($builds)&&abaixoDe($builds,$BASE_DIR)){
  foreach (new DirectoryIterator($builds) as $f){
    if($f->isDot()) continue;
    $c=$f->getPathname();
    $excluidos+=apagarSeAntigo($c,$RETENCAO_BUILDS_HORAS,$AGORA);
  }
}

if($excluidos>0) log_msg("TOTAL REMOVIDOS: $excluidos");
