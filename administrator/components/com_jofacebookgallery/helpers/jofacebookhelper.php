<?php
/*------------------------------------------------------------------------
# com_jofacebookgallery - JO Facebook Gallery Component for Joomla 1.6, 1.7, 2.5, 3.x
# ------------------------------------------------------------------------
# author: http://www.joomcore.com
# copyright Copyright (C) 2011 Joomcore.com. All Rights Reserved.
# @license - http://www.gnu.org/licenses/gpl-2.0.html GNU/GPL
# Websites: http://www.joomcore.com
# Technical Support:  Forum - http://www.joomcore.com/Support
-------------------------------------------------------------------------*/

// No direct access
defined('_JEXEC') or die;
class JoFacebookHelper
{
	function file_get_contents_curl($url) {
		$ch = curl_init();
	    curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, FALSE);
	    curl_setopt($ch, CURLOPT_HEADER, false);
	    curl_setopt($ch, CURLOPT_FOLLOWLOCATION, true);
	    curl_setopt($ch, CURLOPT_URL, $url);
	    curl_setopt($ch, CURLOPT_REFERER, $url);
	    curl_setopt($ch, CURLOPT_RETURNTRANSFER, TRUE);
	    $result = curl_exec($ch);
	    curl_close($ch);
	    return $result;
	} 
	
	public static function getAccountpage($access_token){
		if(!empty($access_token)){
			$token_url = "https://graph.facebook.com/me/accounts?access_token=".$access_token."&expires_in=0";
			$token_content =  json_decode(JoFacebookHelper::file_get_contents_curl($token_url),true);
		}
		return @$token_content;
	}
	
	public static function getAlbumInfo($access_token, $album_page_id){
		if(!empty($access_token)){
			$token_url = "https://graph.facebook.com/".$album_page_id."/albums?access_token=".$access_token."&expires_in=0";
			$token_content =  json_decode(JoFacebookHelper::file_get_contents_curl($token_url),true);
		}
		return @$token_content;
	}
	
	public static function getAlbumdetail($access_token, $album_id){
		if(!empty($access_token)){
			$token_url = "https://graph.facebook.com/".$album_id."?access_token=".$access_token."&expires_in=0";
			$token_content =  json_decode(JoFacebookHelper::file_get_contents_curl($token_url),true);
		}
		return @$token_content;
	}
	
	public static function getPhoto($access_token, $album_id){
		if(!empty($access_token)){
			$token_url = "https://graph.facebook.com/".$album_id."/photos?access_token=".$access_token."&limit=1000&type=normal&expires_in=0";
			$token_content =  json_decode(JoFacebookHelper::file_get_contents_curl($token_url),true);
		}
		return @$token_content;
	}
	
	public static function createAlbum($access_token, $album_name, $album_description) {
		$url = "https://graph.facebook.com/me/albums?access_token=". $access_token;   
		$attachment =  array(
			'name' => $album_name,
			'message' => $album_description
		);
		$ch = curl_init();
		curl_setopt($ch, CURLOPT_URL,$url);
		curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, FALSE);
		curl_setopt($ch, CURLOPT_SSL_VERIFYHOST, 2);
		curl_setopt($ch, CURLOPT_POST, true);
   		curl_setopt($ch, CURLOPT_POSTFIELDS, $attachment);
   		curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);  //to suppress the curl output
		$data = curl_exec($ch);						
		$result = json_decode($data,true);	
	    return $result;
	}	
	
	public static function upLoadphoto($access_token, $fb_album_id, $photo_name, $source){
			$path = JPATH_SITE.'/images/jofacebookgallery/';		
			$attach = array(
				'access_token'=>$access_token, 
				'message'=>$photo_name, 
				'source'=>"@{$path}{$source}"
				);
			$ch = curl_init();
			$url = 'https://graph.facebook.com/'.$fb_album_id.'/photos?access_token='.$access_token;		
			curl_setopt($ch, CURLOPT_URL, $url);
			curl_setopt($ch, CURLOPT_HEADER, false);
			curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
			curl_setopt($ch, CURLOPT_POST, true);
			curl_setopt($ch, CURLOPT_POSTFIELDS, $attach);
			$data = curl_exec($ch);						
			$photo = json_decode($data,true);			
			return $photo["id"]; 
	}

	public static function deletephoto($access_token, $photo_id){
		$url = 'https://graph.facebook.com/'.$photo_id.'/photos?access_token='.$access_token;
		curl_setopt($ch, CURLOPT_URL, $url);
		curl_setopt($ch, CURLOPT_HEADER, false);
		curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
		curl_setopt($ch, CURLOPT_POST, true);
		curl_setopt($ch, CURLOPT_CUSTOMREQUEST, "DELETE");
		echo $data = curl_exec($ch);
	}
	
	public static function getComment($access_token, $comment_from){
		if(!empty($access_token)){
			$token_url = "https://graph.facebook.com/".$comment_from."/comments?access_token=".$access_token."&type=normal&expires_in=0";
			$token_content =  json_decode(JoFacebookHelper::file_get_contents_curl($token_url),true);
		}
		return @$token_content;
	}
	
	public static function commentphoto($accesstoken, $comment_to, $message){
		$urls = "https://graph.facebook.com/".$comment_to."/comments";
	    $attachment =  array(
	            'access_token'  => $accesstoken,
	            'message'       => $message,
	    );
	    // set the target url
	    $ch = curl_init();
	    curl_setopt($ch, CURLOPT_URL, $urls);
	    curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, FALSE);
	    curl_setopt($ch, CURLOPT_SSL_VERIFYHOST, 2);
	    curl_setopt($ch, CURLOPT_POST, true);
	    curl_setopt($ch, CURLOPT_POSTFIELDS, $attachment);
	    curl_setopt($ch, CURLOPT_HEADER, 0);
	    curl_setopt($ch, CURLOPT_RETURNTRANSFER, 1);
	    $result = curl_exec($ch);
	    curl_close ($ch);
	}
	
}