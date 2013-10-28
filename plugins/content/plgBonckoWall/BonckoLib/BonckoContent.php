<?php
/*********************************************************************
@Copyright Copyright (C) 2010- boncko
@license GNU/GPL http://www.gnu.org/copyleft/gpl.html,
Copyright  : boncko 2009-2011
Contact    : http://extensions.boncko.it
Licence    : GNU General Public License
*********************************************************************/


if (! class_exists("BonckoContent") ) {
class BonckoContent {
	var $categoryList="";       // array lista categorie o id categoria singola
	var $getSubCategories=true;  
	var $howManyItem=3;					//quanti articoli estrarre
	var $orderField="modified"; //ordine degli articoli selezionati ordering,tutle,modified,created,random
	var $ascendingOrder=true;
	var $featured=0;						//0 = escusi, 1 solo loro, 2 inclusi
  var $articleid="";          //articolo o arrary di articoli da estrarre
  var $debug=false;
  
  function __construct($_categoryList,$_orderField="created",$_howManyItem=15,$_getSubCategories=true,$_featured=0,$_articleid="",$_debug=false){
  	$this->categoryList=$_categoryList;
   	$this->getSubCategories=$_getSubCategories;
   	$this->howManyItem=$_howManyItem;
	  $this->orderField=$_orderField;
	  $this->ascendingOrder=$_ascendingOrder;
	  $this->featured=$_featured;
    $this->articleid=$_articleid;
    $this->debug=$_debug;
	}
  
  function getItems(){
    global $mainframe;			
    jimport ( 'joomla.utilities.date' );
    $items = array();
    $categoriesId= array();
    $articleId = '';
    
    $db = & JFactory::getDBO ();
    $user = & JFactory::getUser ();
    $aid = 1;
    $contentConfig = &JComponentHelper::getParams ( 'com_content' );
    $noauth = ! $contentConfig->get ( 'shownoauth' );
    $date = new JDate ( );
    $now = $date->toMySQL ();
    $nullDate = $db->getNullDate ();
   // $where = YtSoArticleSlider::getCondition();
    $arrCategoriesId = $this->categoryList;
    $returnList=array();
    
    if (!is_null($arrCategoriesId)){
      if (!is_array($arrCategoriesId)){
        $arrCategoriesId = array($arrCategoriesId);
      }
      $limit   = " LIMIT {$this->howManyItem}";
      $orderBy = BonckoContent::getOrderStm($this->orderField,$ascendingOrder);
      
      if($this->getSubCategories){
      	$allCats = array();
        foreach($arrCategoriesId  as $key=>$catId) {
          $subCats = BonckoContent::getSubCategories($catId);
          $allCats = array_merge($allCats, $subCats);
        }   
      }
      
      if (is_array($this->categoryList)){
        $inCond = " in (" . implode("," , $this->categoryList) . ")";   
      } else { 
        $inCond = " = ". ( int ) $this->categoryList;     
      }
      $query = 'SELECT a.*,u.name as creater,cc.description as catdesc, cc.title as cattitle,' . ' CASE WHEN CHAR_LENGTH(a.alias) THEN CONCAT_WS(":", a.id, a.alias) ELSE a.id END as slug,' . ' CASE WHEN CHAR_LENGTH(cc.alias) THEN CONCAT_WS(":", cc.id, cc.alias) ELSE cc.id END as catslug FROM #__content AS a' . ' INNER JOIN #__categories AS cc ON cc.id = a.catid' . ' left JOIN #__users AS u ON a.created_by = u.id';          
      $query .= ' WHERE a.state = 1 '. ($noauth ? ' AND a.access <= ' . ( int ) $aid . ' AND cc.access <= ' . ( int ) $aid : '') . ' AND (a.publish_up = ' . $db->Quote ( $nullDate ) . ' OR a.publish_up <= ' . $db->Quote ( $now ) . ' ) ' . ' AND (a.publish_down = ' . $db->Quote ( $nullDate ) . ' OR a.publish_down >= ' . $db->Quote ( $now ) . ' )' . ' AND cc.published = 1';
      if ($this->featured == 0) {
        $query .= ' AND a.id not in (SELECT content_id FROM #__content_frontpage )';
      } else if ($this->featured == 1) {
        $query .= ' AND a.id in (SELECT content_id FROM #__content_frontpage )';
      }
      if(is_array($this->articleid)) {
         $articleid = implode(',', $this->articleid ); 
      }
      else  {
        $articleid	= trim( $this->articleid );	     
      }
      if ($articleid) {
        $ids = explode( ',', $articleid );
        JArrayHelper::toInteger( $ids );
        $query .= ' AND (a.id=' . implode( ' OR a.id=', $ids ) . ')';
      }
      if (sizeof($allCats ) > 0) {
        $query .= " AND cc.id in (". implode(",", $allCats) .")";//  echo $query;die;
      } else {
        $query .= " AND cc.id = {$value}";  
      }
      $query .= $orderBy . $limit;  echo '<br/>'.$query.'<br/>'; 
      $db->setQuery ( $query );					
      $rows = $db->loadObjectList ();
      
      $dispatcher =& JDispatcher::getInstance();
      JPluginHelper::importPlugin('content'); 
      $params =& JComponentHelper::getParams('com_content');
      for($i = 0; $i < count ( $rows ); $i ++) {
         //var_dump($rows [$i]);
         echo "</br>";
         $itm = new BonckoCntItem();
         $itm->title=$rows [$i]->title;
         $itm->introImages=$this->getImagesFomHtml($rows [$i]->introtext);
         $results = $dispatcher->trigger ( 'onPrepareContent', array (& $rows [$i], & $params, 10) );
         
         $itm->introTextNoImg=$this->removeImageFromHtml($rows [$i]->introtext);
         //var_dump($itm);
         $returnList[]=$itm;
      }
    }
    return $returnList  ;
  }

  function getOrderStm($orderField,$ascending=true){
  	$orderType=($ascending)?"ASC":"DESC";
    if ($orderField == 'random') {				
      $orderBy =  ' ORDER BY rand()';			
      $orderType="";
    } 
    elseif ($order== 'created' || $orderField == 'modified'){
    	$orderType="DESC";
    }           
    elseif ($this->sort_order_field == 'title' || $this->sort_order_field == 'ordering'){
      $orderType = 'ASC';
    }
    return "ORDER BY " . $orderField . ' ' . $orderType;			
  }
  
  function getSubCategories($catId,$start=true){
		static $categories = array();
		if ($start) {
			 $categories = array();
		}
		$categories[] = $catId;
		$db = &JFactory::getDBO();
    $sql = 'SELECT c.id FROM #__categories c  WHERE c.parent_id = "'. $catId.'"';	
		$db->setQuery($sql);
		$resultSet  = $db->loadObjectList();

		if (sizeof($resultSet) > 0) {
			foreach($resultSet as $item){
				BonckoContent::getSubCategories($item->id,false);
			}			
		}
		return $categories ;
  }
  
  function getImagesFomHtml($str){
    	$regex ="/<img[^>]+>/i";
    	$matches = array();
			preg_match_all ( $regex, $str , $matches );   
			var_dump($matches);
			$images = array(); 
			foreach( $matches[0] as $img_tag) {
				preg_match('/\<img.+src\s*=\s*\"([^\"]*)\"[^\>]*\>/i',$img_tag, $res); 
				$images[]=$res[1];
			} 
			$images = (count($images)) ? $images : array ();
			return $images ;
	}
	
	function removeImageFromHtml($str) {
		$regex1 = "/\<img[^\>]*>/";
		$str = preg_replace ( $regex1, '', $str );
		$regex1 = "/<div class=\"mosimage\".*<\/div>/";
		$str = preg_replace ( $regex1, '', $str );
		$str = trim ( $str );
		return $str;
	}
  
}//end class BonckoContent
}//end if class exist if (! class_exists("BonckoContent") ) {

if (! class_exists("BonckoCntItem") ) { 
class BonckoCntItem {
	var $title="";
	var $introText="DA IMPLEMENTARE";
	var $introTextNoImg="";
	var $fulltext="DA IMPLEMENTARE";
	var $fulltextNoImg="DA IMPLEMENTARE";
	var $introImages="";
	var $fullTextImages="DA IMPLEMENTARE";
	var $URL="DA IMPLEMENTARE";

} //end class 
}//end if class exist
