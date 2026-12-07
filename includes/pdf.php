<?php
function convert_pdf_to_pages(string $pdf,string $editionDir,array $config):array{
 $driver=$config['pdf']['driver']??'pdftoppm';$format=$config['pdf']['format']??'webp';$quality=(int)($config['pdf']['webp_quality']??86);$created=[];
 if($driver==='imagick' && extension_loaded('imagick')){
  $im=new Imagick();$im->setResolution(180,180);$im->readImage($pdf);
  foreach($im as $i=>$frame){$frame->setImageBackgroundColor('white');$frame=$frame->mergeImageLayers(Imagick::LAYERMETHOD_FLATTEN);$frame->setImageFormat($format);if($format==='webp')$frame->setImageCompressionQuality($quality);$name=sprintf('page-%03d.%s',$i+1,$format);$frame->writeImage($editionDir.'/'.$name);$created[]=$name;}
  $im->clear();$im->destroy();return $created;
 }
 $bin=$config['pdf']['binary']??'pdftoppm';$prefix=$editionDir.'/render';$cmd=escapeshellarg($bin).' -f 1 -l 500 -r 160 -'.$format.' -'.($format==='webp'?'q '.$quality.' ':'').' '.escapeshellarg($pdf).' '.escapeshellarg($prefix).' 2>&1';
 exec($cmd,$out,$code);if($code!==0)throw new RuntimeException('PDF conversion failed. Ensure pdftoppm and WebP support are installed. '.implode("\n",$out));
 $ext=$format==='jpeg'?'jpg':$format;foreach(glob($prefix.'-*')?:[] as $f){$new=preg_replace('/-([0-9]+)$/','',basename($f));$n=preg_match('/-([0-9]+)$/',basename($f),$m)?(int)$m[1]:count($created)+1;$dest=sprintf('page-%03d.%s',$n,$ext);rename($f,$editionDir.'/'.$dest);$created[]=$dest;}
 usort($created,fn($a,$b)=>strcmp($a,$b));if(!$created)throw new RuntimeException('No pages were rendered. Check PDF tools and format support.');return $created;
}
