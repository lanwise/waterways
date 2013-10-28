<?php
/*********************************************************************
@Copyright Copyright (C) 2010- boncko
@license GNU/GPL http://www.gnu.org/copyleft/gpl.html,
Copyright  : boncko 2009-2011
Contact    : http://extensions.boncko.it
Licence    : GNU General Public License
*********************************************************************/


defined( '_JEXEC' ) or die( 'Restricted access' );
jimport('joomla.form.formfield');//import the necessary class definition for formfield

class JFormFieldbonckoform extends JFormField {
	
	protected $type = 'bonckoform';

	var	$_name = 'BonckoForm';

	protected function getInput(){
		$html="";
		$view =$this->element['view'];
		switch ($view){
		case 'separator':
            $html="<div style='background-color:#FFCC00;border:1px solid #AAAAAA;margin:0;padding:2px;display:block;clear:both;'>";
            $html.=JText::_($this->element['bonkotxt']);
            $html.="</div>";
		break;
		case 'separator2':
            $html="<div style='background-color:#c3d2e5;border:1px solid #AAAAAA;margin:0;padding:2px;display:block;clear:both;height:15px'>";
            $html.=JText::_($this->element['bonkotxt']);
            $html.="</div>";
		break;
		case 'gd':
            $html="<div style='background-color:#c3d2e5;margin:0;padding:2px;display:block;clear:both;'>";
            $html.="<b>GD library</b> - Information about the PHP GD library on your server. <br />The plugin uses this PHP extension to create thumbnails.";
						if(function_exists("gd_info")){
            	$html.="<br />GD is supported by your server!<br /><br />";
							$gd = gd_info();
							$be_gdarray=array(
										"gd" => "<span style='color:red'>unknown</span>",
										"jpg" => "<span style='color:red'>not enabled</span>",
										"png" => "<span style='color:red'>not enabled</span>",
										"gifr" => "<span style='color:red'>not enabled</span>",
										"gifw" => "<span style='color:red'>not enabled</span>");
							foreach ($gd as $k => $v) {
								if(stristr($k,"gd")!=FALSE){$be_gdarray["gd"]=$v;}
								if((stristr($k,"jpg")!=FALSE||stristr($k,"jpeg")!=FALSE)&&$v==1&&function_exists("imagecreatefromjpeg")){$be_gdarray["jpg"]="enabled";}
								if(stristr($k,"png")!=FALSE&&$v==1&&function_exists("imagecreatefrompng")){$be_gdarray["png"]="enabled";}
								if(stristr($k,"gif read")!=FALSE&&$v==1){$be_gdarray["gifr"]="enabled";}
								if(stristr($k,"gif create")!=FALSE&&$v==1&&function_exists("imagecreatefromgif")){$be_gdarray["gifw"]="enabled";}
							}
            	$html.="GD Version: ".$be_gdarray["gd"]."<br />";
            	$html.="JPG Support: ".$be_gdarray["jpg"]."<br />";
            	$html.="PNG Support: ".$be_gdarray["png"]."<br />";
            	$html.="GIF read Support: ".$be_gdarray["gifr"]."<br />";
            	$html.="GIF create Support: ".$be_gdarray["gifw"]."<br />";
						}else{
            	$html.="<br /><span style='color:red'>GD is not supported by your server!</span><br />";
						}
            $html.="<br /><a href='http://www.bretteleben.de/lang-en/joomla/very-simple-image-gallery/faq-a-troubleshooting.html#faq01' target='_blank'>Very Simple Image Gallery FAQ&Troubleshooting</a>";
            $html.="</div>";
		break;
		case 'categories':
		        $session = JFactory::getSession();
            $options = array();
            $attr = '';
            // Initialize some field attributes.
            $attr .= $this->element['class'] ? ' class="'.(string) $this->element['class'].'"' : '';
            // To avoid user's confusion, readonly="true" should imply disabled="true".
            if ( (string) $this->element['readonly'] == 'true' || (string) $this->element['disabled'] == 'true') { 
               $attr .= ' disabled="disabled"';
            }
            $attr .= $this->element['size'] ? ' size="'.(int) $this->element['size'].'"' : '';
            $attr .= $this->multiple ? ' multiple="multiple"' : '';
            // Initialize JavaScript field attributes.
            $attr .= $this->element['onchange'] ? ' onchange="'.(string) $this->element['onchange'].'"' : '';
            //now get to the business of finding the articles
            $db = &JFactory::getDBO();
            $query = 'SELECT * FROM #__categories WHERE published=1 AND extension = "com_content" ORDER BY parent_id';
            $db->setQuery($query);
            $categories = $db->loadObjectList();
            if ( $categories )
            {
              foreach ( $categories as $val )
              {
                $pt_list 	= $val->parent_id;
                $list 	= @$children[$pt_list] ? $children[$pt_list] : array();
                array_push( $list, $val );
                $children[$pt_list] = $list;
              }
            }
            $list = JHTML::_('menu.treerecurse', 1, '', array(), $children, 9999, 0, 0 );
            //var_dump($list);die;
            $mitems = array();
            $mitems[] = JHTML::_('select.option', '0', '-- '.JText::_('All Categories'));
            foreach ( $list as $item ){//
              $mitems[] = JHTML::_('select.option',  $item->id, '---| '. str_replace("&#160;","-",$item->treename) );
            } 
        
            $html=JHTML::_( 'select.genericlist', $mitems, $this->name,trim($attr), 'value', 'text', $this->value, $this->id ); 
		
            break;
   case 'picasa':
            $session = JFactory::getSession();
            $options = array();
            $attr = '';
            // Initialize some field attributes.
            $attr .= $this->element['class'] ? ' class="'.(string) $this->element['class'].'"' : '';
            // To avoid user's confusion, readonly="true" should imply disabled="true".
            if ( (string) $this->element['readonly'] == 'true' || (string) $this->element['disabled'] == 'true') { 
               $attr .= ' disabled="disabled"';
            }
            $attr .= $this->element['size'] ? ' size="'.(int) $this->element['size'].'"' : '';
            $attr .= $this->multiple ? ' multiple="multiple"' : '';
            // Initialize JavaScript field attributes.
            $attr .= ' onchange="'.(string) $this->element['onchange'].'pvalue(this);"';
            $mitems = array();
            $mitems[] = JHTML::_('select.option', 'user', JText::_(trim('BONCKOWALL_UTENTE')));
            $mitems[] = JHTML::_('select.option', 'search', JText::_(trim('BONCKOWALL_RICERCA')));
            $mitems[] = JHTML::_('select.option', 'album', JText::_(trim('BONCKOWALL_ALBUM')));
            
            $html.='<script language="JavaScript">

             function pvalue(el){      
              lbl1=" ";
              lbl2=" ";
              document.getElementById("jform_params_pvalue2-lbl").innerHTML="";
              document.getElementById("jform_params_pvalue2").style.display="none";
              sel=el.options[el.selectedIndex].value+""; 

              if(sel.indexOf("album") >-1 ){         
                lbl1="'.JText::_('BONCKOWALL_UTENTE').'";
                lbl2="'.JText::_('BONCKOWALL_ALBUM').'";
                document.getElementById("jform_params_pvalue2").style.display="block";
              }
              if(sel.indexOf("user") >-1 ){         
                lbl1="'.JText::_('BONCKOWALL_UTENTE').'";
             }

             if(sel.indexOf("search") >-1 ){         
               lbl1="'.JText::_('BONCKOWALL_RICERCA').'";   
             }
             //alert(sel+" "+lbl);
             document.getElementById("jform_params_pvalue-lbl").innerHTML=lbl1;
             document.getElementById("jform_params_pvalue2-lbl").innerHTML=lbl2;
           
            }
            </script>
            ';        
            $html.=JHTML::_( 'select.genericlist', $mitems, $this->name,trim($attr), 'value', 'text', 'search', $this->id ); 
            break;
  case 'flikr':
            $session = JFactory::getSession();
            $options = array();
            $attr = '';
            // Initialize some field attributes.
            $attr .= $this->element['class'] ? ' class="'.(string) $this->element['class'].'"' : '';
            // To avoid user's confusion, readonly="true" should imply disabled="true".
            if ( (string) $this->element['readonly'] == 'true' || (string) $this->element['disabled'] == 'true') { 
               $attr .= ' disabled="disabled"';
            }
            $attr .= $this->element['size'] ? ' size="'.(int) $this->element['size'].'"' : '';
            $attr .= $this->multiple ? ' multiple="multiple"' : '';
            // Initialize JavaScript field attributes.
            $attr .= ' onchange="'.(string) $this->element['onchange'].'fvalue(this);"';
            $mitems = array();
            $mitems[] = JHTML::_('select.option', 'user', JText::_(trim('BONCKOWALL_UTENTE')));
            $mitems[] = JHTML::_('select.option', 'group', JText::_(trim('BONCKOWALL_GRUPPO')));
            $mitems[] = JHTML::_('select.option', 'search', JText::_(trim('BONCKOWALL_RICERCA')));
            $mitems[] = JHTML::_('select.option', 'album', JText::_(trim('BONCKOWALL_ALBUM')));
            
            $html.='<script language="JavaScript">

             function fvalue(el){      
              lbl1=" ";
              lbl2=" ";
              document.getElementById("jform_params_fvalue2-lbl").innerHTML="";
              document.getElementById("jform_params_fvalue2").style.display="none";
              sel=el.options[el.selectedIndex].value+""; 

              if(sel.indexOf("album") >-1 ){         
                lbl1="'.JText::_('BONCKOWALL_UTENTE').'";
                lbl2="'.JText::_('BONCKOWALL_ALBUM').'";
                document.getElementById("jform_params_fvalue2").style.display="block";
              }
              if(sel.indexOf("user") >-1 ){         
                lbl1="'.JText::_('BONCKOWALL_UTENTE').'";
             }
              if(sel.indexOf("group") >-1 ){         
                lbl1="'.JText::_('BONCKOWALL_GRUPPO').'";
             }
             if(sel.indexOf("search") >-1 ){         
               lbl1="'.JText::_('BONCKOWALL_RICERCA').'";   
             }
             //alert(sel+" "+lbl);
             document.getElementById("jform_params_fvalue-lbl").innerHTML=lbl1;
             document.getElementById("jform_params_fvalue2-lbl").innerHTML=lbl2;
           
            }
            </script>
            ';        
            $html.=JHTML::_( 'select.genericlist', $mitems, $this->name,trim($attr), 'value', 'text', 'album', $this->id ); 
            break;            
    case 'ytube':
            $session = JFactory::getSession();
            $options = array();
            $attr = '';
            // Initialize some field attributes.
            $attr .= $this->element['class'] ? ' class="'.(string) $this->element['class'].'"' : '';
            // To avoid user's confusion, readonly="true" should imply disabled="true".
            if ( (string) $this->element['readonly'] == 'true' || (string) $this->element['disabled'] == 'true') { 
               $attr .= ' disabled="disabled"';
            }
            $attr .= $this->element['size'] ? ' size="'.(int) $this->element['size'].'"' : '';
            $attr .= $this->multiple ? ' multiple="multiple"' : '';
            // Initialize JavaScript field attributes.
            $attr .= ' onchange="'.(string) $this->element['onchange'].'tvalue(this);"';
            $mitems = array();
            $mitems[] = JHTML::_('select.option', 'recently_featured        ', JText::_(trim('BONCKOWALL_RECENTLY_FEATURED        ')));
            $mitems[] = JHTML::_('select.option', 'top_rated_today          ', JText::_(trim('BONCKOWALL_TOP_RATED_TODAY          ')));
            $mitems[] = JHTML::_('select.option', 'top_rated_this_week      ', JText::_(trim('BONCKOWALL_TOP_RATED_THIS_WEEK      ')));
            $mitems[] = JHTML::_('select.option', 'top_rated_this_month     ', JText::_(trim('BONCKOWALL_TOP_RATED_THIS_MONTH     ')));
            $mitems[] = JHTML::_('select.option', 'top_rated_all_time       ', JText::_(trim('BONCKOWALL_TOP_RATED_ALL_TIME       ')));
            $mitems[] = JHTML::_('select.option', 'top_favorites_today      ', JText::_(trim('BONCKOWALL_TOP_FAVORITES_TODAY      ')));
            $mitems[] = JHTML::_('select.option', 'top_favorites_this_week  ', JText::_(trim('BONCKOWALL_TOP_FAVORITES_THIS_WEEK  ')));
            $mitems[] = JHTML::_('select.option', 'top_favorites_this_month ', JText::_(trim('BONCKOWALL_TOP_FAVORITES_THIS_MONTH ')));
            $mitems[] = JHTML::_('select.option', 'top_favorites_all_time   ', JText::_(trim('BONCKOWALL_TOP_FAVORITES_ALL_TIME   ')));
            $mitems[] = JHTML::_('select.option', 'most_viewed_today        ', JText::_(trim('BONCKOWALL_MOST_VIEWED_TODAY        ')));
            $mitems[] = JHTML::_('select.option', 'most_viewed_this_week    ', JText::_(trim('BONCKOWALL_MOST_VIEWED_THIS_WEEK    ')));
            $mitems[] = JHTML::_('select.option', 'most_viewed_this_month   ', JText::_(trim('BONCKOWALL_MOST_VIEWED_THIS_MONTH   ')));
            $mitems[] = JHTML::_('select.option', 'most_viewed_all_time     ', JText::_(trim('BONCKOWALL_MOST_VIEWED_ALL_TIME     ')));
            $mitems[] = JHTML::_('select.option', 'most_popular_today       ', JText::_(trim('BONCKOWALL_MOST_POPULAR_TODAY       ')));
            $mitems[] = JHTML::_('select.option', 'most_popular_this_week   ', JText::_(trim('BONCKOWALL_MOST_POPULAR_THIS_WEEK   ')));
            $mitems[] = JHTML::_('select.option', 'most_popular_this_month  ', JText::_(trim('BONCKOWALL_MOST_POPULAR_THIS_MONTH  ')));
            $mitems[] = JHTML::_('select.option', 'most_popular_all_time    ', JText::_(trim('BONCKOWALL_MOST_POPULAR_ALL_TIME    ')));
            $mitems[] = JHTML::_('select.option', 'most_recent              ', JText::_(trim('BONCKOWALL_MOST_RECENT              ')));
            $mitems[] = JHTML::_('select.option', 'most_discussed_today     ', JText::_(trim('BONCKOWALL_MOST_DISCUSSED_TODAY     ')));
            $mitems[] = JHTML::_('select.option', 'most_discussed_this_week ', JText::_(trim('BONCKOWALL_MOST_DISCUSSED_THIS_WEEK ')));
            $mitems[] = JHTML::_('select.option', 'most_discussed_this_month', JText::_(trim('BONCKOWALL_MOST_DISCUSSED_THIS_MONTH')));
            $mitems[] = JHTML::_('select.option', 'most_discussed_all_time  ', JText::_(trim('BONCKOWALL_MOST_DISCUSSED_ALL_TIME  ')));
            $mitems[] = JHTML::_('select.option', 'most_responded_today     ', JText::_(trim('BONCKOWALL_MOST_RESPONDED_TODAY     ')));
            $mitems[] = JHTML::_('select.option', 'most_responded_this_week ', JText::_(trim('BONCKOWALL_MOST_RESPONDED_THIS_WEEK ')));
            $mitems[] = JHTML::_('select.option', 'most_responded_this_month', JText::_(trim('BONCKOWALL_MOST_RESPONDED_THIS_MONTH')));
            $mitems[] = JHTML::_('select.option', 'most_responded_all_time  ', JText::_(trim('BONCKOWALL_MOST_RESPONDED_ALL_TIME  ')));                        
            $mitems[] = JHTML::_('select.option', 'search_relevance         ', JText::_(trim('BONCKOWALL_SEARCH_RELEVANCE         ')));
            $mitems[] = JHTML::_('select.option', 'search_published         ', JText::_(trim('BONCKOWALL_SEARCH_PUBLISHED         ')));
            $mitems[] = JHTML::_('select.option', 'search_viewCount         ', JText::_(trim('BONCKOWALL_SEARCH_VIEWCOUNT         ')));
            $mitems[] = JHTML::_('select.option', 'search_rating            ', JText::_(trim('BONCKOWALL_SEARCH_RATING            ')));
            $mitems[] = JHTML::_('select.option', 'user_uploads             ', JText::_(trim('BONCKOWALL_USER_UPLOADS             ')));
            $mitems[] = JHTML::_('select.option', 'user_favorites           ', JText::_(trim('BONCKOWALL_USER_FAVORITES           ')));
            $mitems[] = JHTML::_('select.option', 'user_subscriptions       ', JText::_(trim('BONCKOWALL_USER_SUBSCRIPTIONS       ')));
            $mitems[] = JHTML::_('select.option', 'channel                  ', JText::_(trim('BONCKOWALL_CHANNEL                  ')));
            //var_dump($attr);
 
            
            $html.='<script language="JavaScript">
             
             
             function tvalue(el){      
              lbl="";
             document.getElementById("jform_params_yvalue-lbl").innerHTML="";
             document.getElementById("jform_params_yvalue").style.display="none";
             sel=el.options[el.selectedIndex].value+""; 
          
             if(sel.indexOf("search") >-1 ){         
               lbl="'.JText::_('BONCKOWALL_CERCA').'"
               document.getElementById("jform_params_yvalue").style.display="block";
              
             }
             if(sel.indexOf("user") >-1 ){         
               lbl="'.JText::_('BONCKOWALL_USER').'";
               document.getElementById("jform_params_yvalue").style.display="block";
   
               
             }
             if(sel.indexOf("channel") >-1 ){         
               lbl="'.JText::_('BONCKOWALL_CHANNEL').'";
               document.getElementById("jform_params_yvalue").style.display="block";     
              
             }
             //alert(sel+" "+lbl);
             document.getElementById("jform_params_yvalue-lbl").innerHTML=lbl;
           
            }
            </script>
            ';        
            $html.=JHTML::_( 'select.genericlist', $mitems, $this->name,trim($attr), 'value', 'text', 'user_uploads             ', $this->id ); 
            break;
    
		default:
            $html="<div style='background-color:#c3d2e5;margin:0;padding:2px;display:block;clear:both;'>";
            $html.="<b>Other settings</b>";
            $html.="</div>";
		break;

		}
		return $html;
	}
}