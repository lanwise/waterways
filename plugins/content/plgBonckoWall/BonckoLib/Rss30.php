<?php
/*********************************************************************
@Copyright Copyright (C) 2010- boncko
@license GNU/GPL http://www.gnu.org/copyleft/gpl.html,
Copyright  : boncko 2009-2011
Contact    : http://extensions.boncko.it
Licence    : GNU General Public License
*********************************************************************/


if (!class_exists('rssFile30', false)) {
	class rssFile30{
		var $rss;
		var $rssPath;
		var $rssURL;
		function __construct($rss,$rssPath,$rssURL){
			$this->rss     =$rss;
			$this->rssPath =$rssPath;
			$this->rssURL  =$rssURL;
		}
		function getRss(){
			return   $this->rss ;
		}
		function getRssPath(){
			return   $this->rssPath ;
		}
		function getRssURL(){
			return   $this->rssURL ;
		}
		function setRss($rss){
			$this->rss=$rss;
		}
		function setRssPath($rssPath){
			$this->rssPath=$rssPath;
		}
		function setRssURL($rssURL){
			$this->rssURL=$rssURL;
		}
	} // end calss rssFile
}//end if class_exist

if (!class_exists('rssItem30', false)) {
	class rssItem30{
		static function cmpName($a, $b){
			
			$x=strcasecmp($a->getMediaName(),$b->getMediaName());
			if($x==0) return 0;
			return ($x<0)?-1:1;
		}
		static function cmpNameInverse($a, $b){
			return strcasecmp($b->getMediaName(),$a->getMediaName());
		}
		static function cmpDate($a, $b){
			if ($a->getMediaDate()==$b->getMediaDate()) return 0;
			if ($a->getMediaDate()> $b->getMediaDate()) return 1;
			if ($a->getMediaDate()< $b->getMediaDate()) return -1;
		}
		static function cmpDateInverse($a, $b){
			if ($a->getMediaDate()==$b->getMediaDate()) return 0;
			if ($a->getMediaDate()< $b->getMediaDate()) return 1;
			if ($a->getMediaDate()> $b->getMediaDate()) return -1;
		}
		static function cmpPath($a, $b){
			return strcasecmp($a->getMediaPath(),$b->getMediaPath());
		}
		static function cmpRandom($a, $b){
			return (rand()%3 - 1);
		}
		
		var $title;
		var $guid;
		var $thumbnail;
		var $content;
		var $mediaUrl;
		var $mediaPath;
		var $mediaName;
		var $mediaType;
		var $used;
		var $mediaDate; 
		var $showLink;
		var $link;
		var $description;
		var $_debug=false;

		function __toString(){
			$rssText='
      <item>
       '.$this->getTitleTag().'
       '.$this->getGuidTag().'
       '.$this->getLinkTag().'
       '.$this->getThumbnailTag().'
       '.$this->getContentTag().' 
       '.$this->getDescriptionTag().'
      </item>';
              
			return $rssText;
		}

  	function debug($msg){
  		if ($this->_debug) JFactory::getApplication()->enqueueMessage( "RSSItem30:".JText::_( $msg ), 'debug' );
	  }
  	function error($msg){
  		if ($this->_debug) JFactory::getApplication()->enqueueMessage( "RSSItem30:".JText::_( $msg ), 'error' );
	  }
	  
		function __construct($mediaPath,$mediaUrl,$_title,$playIco,$showLink,$description="",$fixedImgLink="",$_debug=false){
			$this->_debug=$_debug;
			$this->debug(" mediaPath=".$mediaPath." mediaUrl=".$mediaUrl." title=".$_title);
			$this->used=FALSE;
			$this->mediaDate=(file_exists($mediaPath))?filemtime( $mediaPath):new JDate ( );
			$this->showLink=$showLink;
			$this->title =$_title;
			$this->guid=substr(md5($mediaPath),0,10);
			$this->mediaUrl=$mediaUrl;
			$this->mediaPath=$mediaPath;
			$this->mediaName=basename($mediaPath);
			$this->description=$description;
			
			switch ($this->showLink){
				case 0:$this->link="";
				break;
				case 1:if($mediaUrl!=""){
					$this->link=$mediaUrl;
				}
				break;
				case 2:
					
				$this->link=$mediaUrl.".php";
				$this->linkFileCreate();
				break;
				case 3:$this->link=$fixedImgLink;
				break;
			}
			
			if(substr(strtolower($mediaPath),-3) == 'flv'){
				$this->mediaType="video";
				$this->thumbnail=$playIco;
				$this->content=$mediaUrl;
			}else{
				$this->thumbnail=$mediaUrl;
				$this->content=$mediaUrl;
				$this->mediaType="img";
			}

			$this->debug("MEDIA NAME:".$this->mediaName." MEDIA PATH:".$this->mediaPath);
      //var_dump($this);
		}
	  
	  function linkFileCreate(){
	  	$fn=$this->mediaPath.".php";

  	if (!file_exists($fn)){
    try{
    
       $file_handle = fopen($fn, "w");
       if (!$file_handle) {
          $this->error(JText::_(CANNOT_CREATE_FILE).$fn);
       }
       fwrite($file_handle,'<html>
 <body>
  '.JText::_(CUSTOMIZE_LINK_TXT).$fn.'
  <img src="'.$this->mediaUrl.'" />
 </body>
</html');
  
       fclose($file_handle);
       
    }catch(Exception $e)
    {
      echo 'Message: ' .$e->getMessage();
    }
   } 
  
  }
		function getMediaName(){
			return $this->mediaName;
		}

		function getMediaUrl(){
			return $this->mediaUrl;
		}
		function getTitleTag(){
			return '<title>'.$this->title.'</title>';
		}
		function getTitle(){
			return $this->title;
		}
		function getGuidTag(){
			return '<guid>'.$this->guid.'</guid>';
		}
		function getGuid(){
			return $this->guid;
		}
		function setGuid($guid){
			$this->guid=$guid;
		}
		function getLinkTag(){
			return ($this->showLink!=0)?'<link>'.$this->link.'</link>':"";
		}
		function getLink(){
			return $this->link;
		}
		function getDescription(){
			return $this->description;
		}
		function getThumbnailTag(){
			return '<media:thumbnail  url="'.$this->thumbnail.'"/>';
		}
		function getDescriptionTag(){
			return '<media:description >'.$this->description.'</media:description>
<description>'.$this->description.'</description>'; 
			
		}
		function getThumbnail(){ 
			return $this->thumbnail;
		}
		function getContentTag(){
			return ($this->mediaType=='video')?'<media:content type="video/x-flv" url="'.$this->content.'"/>':'<media:content url="'.$this->content.'"/>';

		}
		function getContent(){
			return $this->content;

		}
		function getMediaType(){
			return $this->MediaType;
		}

		function isUsed(){
			return $this->used;
		}

		function setUsed($bool){
			$this->used=$bool;
		}

		function isVideo(){
			return $this->MediaType=="video";
		}

		function getMediaPath(){
			return $this->mediaPath;
		}

		function getMediaDate(){
			return $this->mediaDate;
		}

	}
}//end if class_exist

if (!class_exists('rssItemList30', false)) {
	class rssItemList30 extends ArrayObject {
		
		private static $itemExt = array("JPG","PNG","GIF","PNG","FLV","FLW");
		private $music;
		private $logo;
		private $_debug=false;
    //$_showLinkMode 0 none 1 original media/custom 
    //$_FixedLink=""
		public static function FromFileSystem($_directory="",$_showLink=true,$_crateThumbs=true,$_playico="",$_logo="",$_music="",$_fixedImgLink="",$_filterRegEx='/BNCKTMB/i',$_debug=false) { 
			$instance = new self();
			$instance->initFromFileSystem($_directory,$_showLink,$_crateThumbs,$_playico,$_logo,$_music,$_fixedImgLink,$_filterRegEx,$_debug);
		  return $instance;     
		}
		public static function FromContent($_categoryList,$_orderField="created",$_howManyItem=15,$_getSubCategories=true,$_featured=0,$_articleid="",$_showLinkMode,$_crateThumbs,$_debug=false) { 
			$instance = new self();
			$instance->initFromContent($_categoryList,$_orderField,$_howManyItem,$_getSubCategories,$_featured,$_articleid,$_showLink,$_crateThumbs,$_debug);
		  return $instance;     
		}
  	function debug($msg){
  		if ($this->_debug) JFactory::getApplication()->enqueueMessage( "rssItemList30:".JText::_( $msg ), 'debug' );
	  }
		
		function initFromContent($_categoryList,$_orderField="created",$_howManyItem=15,$_getSubCategories=true,$_featured=0,$_articleid="",$_logo="",$_music="",$_debug=false){
			$this->setLogo($_logo);
			$this->setMusic($_music);
			$this->_debug=$_debug;
			require_once ('BonckoContent.php');
			$c=new BonckoContent($_categoryList,$_orderField,$_howManyItem,$_getSubCategories,$_featured,$_articleid,$_debug);
			$ItemList =$c->getItems();
			foreach($ItemList as $Item){
				if(count($Item->introImages>0)){
				  $path_parts = pathinfo($Item->introImages[0]);
   	      $this->append(new rssItem30($Item->introImages[0],$path_parts['dirname'],$path_parts['basename'],$_playico,$_showLink,$this->_debug,$_link,$Item->introTextNoImg));
   	    }
      }  
	  }
		
		function initFromFileSystem($_directory,$_showLink=true,$_crateThumbs=true,$_playico="",$_logo="",$_music="",$_fixedImgLink="",$_filterRegEx='/BNCKTMB/i',$_debug=false){
			$this->setLogo($_logo);
			$this->setMusic($_music);
			$this->_debug=$_debug;
			$_directory=trim($_directory,'\\');
			$_directory=trim($_directory,'/');

		  $directory=JPATH_SITE.DS.$_directory;
			$url=JURI :: base().$_directory;

			if ($dh = opendir($directory)) {
				while (($f = readdir($dh)) !== false) {
					$this->debug("FILE:".$f);
					$getExt = explode ('.', $f);
					$getExt = strtoupper($getExt[count($getExt)-1]);
					if(in_array($getExt,rssItemList30::$itemExt) && !preg_match($_filterRegEx,strtoupper($f))){
						$_description="";
						$fdesc=$directory.'/'.$f.'.txt';
						if(file_exists ($fdesc )){
							$fh = fopen($fdesc, 'r');
              $_description = fread($fh, filesize($fdesc));
              fclose($fh);
						}
  					$vowels = array(".", "_", "-", "jpg","flv", "gif", "JPG", "GIF","FLV");
	     		  $title =str_replace($vowels, " ", $f);
  					$this->append(new rssItem30($directory.DS.$f,$url.'/'.$f,$title,$_playico,$_showLink,$_description,$_fixedImgLink,$this->_debug));
					}
				}
				closedir($dh);
			}
		}
		
		function append($_obj){
			if(get_class($_obj)=="rssItem30"){
				parent::append($_obj);
				return;
			}
			if(get_class($_obj)=="rssItemList30"){
				$iterator = $_obj->getIterator();
				while($iterator->valid()) {
					$this->append($iterator->current());
					$iterator->next();
				}
				return;
			}
		}
		function getMusic(){
			return $this->music;
		}
		function setMusic($_music){
			if($_music!="")
			$this->music='<atom:link rel="enclosure" type="audio/mpeg" length="1337" href="'.$_music.'" />';
		}
		function getLogo(){
			return $this->logo;
		}
		function setLogo($_logo){
			if($_logo!="")
			$this->logo='<atom:icon>'.$_logo.'</atom:icon>';
		}
		function sortByItemName(){
			$this->uasort('rssItem30::cmpName');
		}
		function sortByItemNameReverse(){
			$this->uasort('rssItem30::cmpNameInverse');
		}
		function sortByItemDate(){
			$this->uasort('rssItem30::cmpDate');
		}
		function sortByItemDateReverse(){
			$this->uasort('rssItem30::cmpDateInverse');
		}
		function sortByItemPath(){
			$this->uasort('rssItem30::cmpPath');
		}
		function sortRandom(){
			$this->uasort('rssItem30::cmpRandom');
		}
		function __toString(){
			$rss=
  '<?xml version="1.0" encoding="utf-8" standalone="yes"?>
   <rss version="2.0" xmlns:media="http://search.yahoo.com/mrss" xmlns:atom="http://www.w3.org/2005/Atom">
    <channel>
    '.$this->getMusic().'
    '.$this->getLogo();
			$iterator = $this->getIterator();
			$i=1000;
			while($iterator->valid()) {
				//echo $iterator->key() . ' => ' . $iterator->current() . "<br>\n";
				//echo "<!--".$iterator->current()->__toString()."<br>\n-->";
				$guid=$iterator->current()->getGuid();
				$guid=$i.$guid."";
				$iterator->current()->setGuid($guid);
				$rss.=$iterator->current()->__toString();
				$iterator->next();
				$i++;
			}
			$rss.='
    </channel>
   </rss>';
			return $rss;
		}

	}
}
?>