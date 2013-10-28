<?php

/**
 * @version		$Id$
 * @package		Joomla.Administrator
 * @subpackage	JoomDOC
 * @author      ARTIO s.r.o., info@artio.net, http:://www.artio.net
 * @copyright	Copyright (C) 2011 Artio s.r.o.. All rights reserved.
 * @license		GNU General Public License version 2 or later; see LICENSE.txt
 */

defined('_JEXEC') or die;

/* @var $this JoomDOCViewDocuments */

JHtml::_('behavior.modal');

$config = JoomDOCConfig::getInstance();

echo '<form action="' . JRoute::_(JoomDOCRoute::viewDocuments($this->access->relativePath, $this->access->alias)) . '" method="post" name="adminForm" id="adminForm" enctype="multipart/form-data">';
echo '<div id="documents" style="padding:15px;">';

// if path is not root display back link
if (!$this->access->inRoot && $this->access->relativePath) {
    $parentAlias = $this->root->parent ? $this->root->parent->full_alias : null;
    echo '<a class="back" href="' . JRoute::_(JoomDOCRoute::viewDocuments(JoomDOCFileSystem::getParentPath($this->access->relativePath), $parentAlias)) . '" title="">' . JText::_('JOOMDOC_BACK') . '</a>';
}

if ($this->access->inRoot && !$this->access->docid && $config->defaultTitle) {
    // in root display default title if root hasn't document
    echo '<h1>' . $config->defaultTitle . '</h1>';
} else {
    // otherwise display document title or path as title. display title only if is published. but owner will see it always.
    echo '<h1>' . (($this->access->docid AND $this->root->document->published==JOOMDOC_STATE_PUBLISHED) ? $this->root->document->title : $this->access->relativePath) . '</h1>';
}

if ($this->access->inRoot && !$this->access->docid && $config->defaultDescription) {
    // in root display default description if root hasn't document
    echo '<p>' . $config->defaultDescription . '</p>';
} elseif ($this->access->docid && ($description = JString::trim($this->root->document->description))) {
    // otherwise display document description if available
    echo '<p>' . $description . '</p>';
}

if ($config->useSearch) {
    echo '<div id="search"><h2>' . JText::_('JOOMDOC_SEARCH') . '</h2>';
    // tools to unpack/pack search form
    echo '<a href="javascript:JoomDOC.setSearchTools(\'1\')" id="openSearch" class="openSearch" title="">' . JText::_('JOOMDOC_SEARCH_OPEN') . '</a>';
    echo '<a href="javascript:JoomDOC.setSearchTools(\'0\')" id="closeSearch" class="closeSearch" title="">' . JText::_('JOOMDOC_SEARCH_CLOSE') . '</a>';
    echo '<table id="searchBox">';
    // keywords field
    echo '<tr><td><label for="joomdoc_keywords">' . JText::_('JOOMDOC_SEARCH_KEYWORDS') . '</label></td>';
    echo '<td><input name="joomdoc_keywords" id="joomdoc_keywords" value="' . $this->escape($this->search->keywords) . '" /></td></tr>';
    // parents field
    echo '<tr><td><label for="joomdoc_parent">' . JText::_('JOOMDOC_SEARCH_PARENTS') . '</label></td><td>';
    echo JHtml::_('joomdoc.parents', $this->search->parent);
    echo '</td></tr>';
    // searching areas
    echo '<tr><td><label>' . JText::_('JOOMDOC_SEARCH_AREAS') . '</label></td>';
    echo '<td>';
    // area title
    echo '<input type="checkbox" class="checkbox"  name="joomdoc_area_title" id="joomdoc_area_title" value="1" ' . ($this->search->areaTitle ? 'checked="checked"' : '') . ' />';
    echo '<label for="joomdoc_area_title">' . JText::_('JOOMDOC_SEARCH_AREA_TITLE') . '</label>';
    // area text
    echo '<input type="checkbox" class="checkbox"  name="joomdoc_area_text" id="joomdoc_area_text" value="1" ' . ($this->search->areaText ? 'checked="checked"' : '') . ' />';
    echo '<label for="joomdoc_area_text">' . JText::_('JOOMDOC_SEARCH_AREA_TEXT') . '</label>';
    // area meta data
    echo '<input type="checkbox" class="checkbox"  name="joomdoc_area_meta" id="joomdoc_area_meta" value="1" ' . ($this->search->areaMeta ? 'checked="checked"' : '') . ' />';
    echo '<label for="joomdoc_area_meta">' . JText::_('JOOMDOC_SEARCH_AREA_META') . '</label>';
    // area full text
    echo '<input type="checkbox" class="checkbox"  name="joomdoc_area_full" id="joomdoc_area_full" value="1" ' . ($this->search->areaFull ? 'checked="checked"' : '') . ' />';
    echo '<label for="joomdoc_area_full">' . JText::_('JOOMDOC_SEARCH_AREA_FULL') . '</label>';
    echo '</td></tr>';
    // searching keyword type
    echo '<tr><td><label for="joomdoc_type">' . JText::_('JOOMDOC_SEARCH_TYPE') . '</label></td><td>';
    $options = array();
    $options[] = JHtml::_('select.option', JOOMDOC_SEARCH_ANYKEY, JText::_('JOOMDOC_SEARCH_ANYKEY'));
    $options[] = JHtml::_('select.option', JOOMDOC_SEARCH_ALLKEY, JText::_('JOOMDOC_SEARCH_ALLKEY'));
    $options[] = JHtml::_('select.option', JOOMDOC_SEARCH_PHRASE, JText::_('JOOMDOC_SEARCH_PHRASE'));
    $options[] = JHtml::_('select.option', JOOMDOC_SEARCH_REGEXP, JText::_('JOOMDOC_SEARCH_REGEXP'));
    echo JHtml::_('select.genericlist', $options, 'joomdoc_type', '', 'value', 'text', $this->search->type);
    echo '</td></tr>';
    // searching ordering
    echo '<tr><td><label for="joomdoc_ordering">' . JText::_('JOOMDOC_SEARCH_ORDERING') . '</label></td><td>';
    $options = array();
    $options[] = JHtml::_('select.option', JOOMDOC_ORDER_NEWEST, JText::_('JOOMDOC_SEARCH_NEWEST'));
    $options[] = JHtml::_('select.option', JOOMDOC_ORDER_OLDEST, JText::_('JOOMDOC_SEARCH_OLDEST'));
    $options[] = JHtml::_('select.option', JOOMDOC_ORDER_HITS, JText::_('JOOMDOC_SEARCH_POPULAR'));
    $options[] = JHtml::_('select.option', JOOMDOC_ORDER_TITLE, JText::_('JOOMDOC_SEARCH_ALPHA'));
    echo JHtml::_('select.genericlist', $options, 'joomdoc_ordering', '', 'value', 'text', $this->search->ordering);
    echo '</td></tr>';
    echo '<tr><td></td><td><button onclick="return JoomDOC.searchSubmit()">' . JText::_('JOOMDOC_SEARCH_SUBMIT') . '</button><button onclick="JoomDOC.resetSubmit()">' . JText::_('JOOMDOC_SEARCH_RESET') . '</button></td></tr>';
    echo '</table>';
    echo '</div>';
}

if (JoomDOCAccessFileSystem::uploadFile($this->access->docid, $this->access->relativePath)) {
	
	if (JOOMDOC_ISJ3){ //to match J3 design and not break old
	    echo '<div class="upload" style="">';
	    echo '<div class="btn-group pull-left">';
	    echo '<label class="btn" style="padding:2px 14px 1px 14px	;height:23px;vertical-align:middle;line-height:18px">';
	    echo '<span style="position:relative;top:2px">' . JText::_('JOOMDOC_UPLOAD') . ':</span>';
	    echo '<input type="file" name="upload" id="upload" style="height:auto;line-height:normal;width:210px"/>';
	    echo '</label>';
	    echo '<button type="submit" class="btn" onclick="return JoomDOC.upload(this)">' . JText::_('JOOMDOC_UPLOAD') . '</button>';
	    echo '</div>';
	    echo '<label style="padding: 5px 0px 0px 16px; font-weight: bold; margin-right: 5px;" class="hasTip filter-search-lbl pull-left" for="iszip" title="' . $this->getTooltip('JOOMDOC_DOCUMENTS_UNPACK_ZIP') . '">' . JText::_('JOOMDOC_DOCUMENTS_UNPACK_ZIP') . '';
	    echo '<input type="checkbox" name="iszip" id="iszip" value="1" style="position: relative; border: none; margin: 3px 5px 0px 0px;" class="pull-left" /></label>';
	    echo '<div class="clearfix"></div>';
	    echo '</div>';
	} else {
	    echo '<div class="upload" style="height: 40px;">';
	    echo '<div class="btn-group pull-left">';
	    echo '<div class="myfileupload-buttonbar pull-left">';
	    echo '<label class="myui-button">';
	    echo '<span >' . JText::_('JOOMDOC_UPLOAD') . '</span>';
	    echo '<input type="file" name="upload" id="upload" class="btn" />';
	    echo '</label>';
	    echo '</div>';
	    echo '<button type="submit" class="btn" onclick="return JoomDOC.upload(this)">' . JText::_('JOOMDOC_UPLOAD') . '</button>';
	    echo '</div>';
	    echo '<label style="padding: 0px 4px 0px 20px; font-weight: bold; margin-right: 5px;" class="hasTip filter-search-lbl pull-left" for="iszip" title="' . $this->getTooltip('JOOMDOC_DOCUMENTS_UNPACK_ZIP') . '">' . JText::_('JOOMDOC_DOCUMENTS_UNPACK_ZIP') . '</label>';
	    echo '<input type="checkbox" name="iszip" id="iszip" value="1" style="position: relative; border: none; margin-top: 3px;" class="pull-left" />';
	    echo '<div class="clearfix"></div>';
	    echo '</div>';
	}
}

$this->root->initIteration();

// check if document allow display files without documents
$filesWithouDoc = false;
if ($this->access->docid) {
    $params = new JRegistry($this->root->document->params);
    $filesWithouDoc = (int) $params->get('files_without_doc', 1);
}
$filesWithouDoc = $config->filesWithoutDoc || $filesWithouDoc;

$class = null;

if (!$this->root->hasNext()) {
    // folder is empty
    echo '<p class="empty">' . JText::_('JOOMDOC_EMPTY_FOLDER') . '</p>';
}

$files = $folders = array();

while ($this->root->hasNext()) {

    $item = $this->root->getNext();
    $access = new JoomDOCAccessHelper($item);

    if ($access->docid)
        $item->document->description = JoomDOCHelper::applyContentPlugins($item->document->description);

    // save files/folders names for next using
    $access->isFile ? $files[] = $item->getFileName() : $folders[] = $item->getFileName();

    // no subfolders
    if ($access->isFolder && !$config->showSubfolders)
        continue;

    // no display files without doc	
    if (!$filesWithouDoc && !$access->docid && $access->isFile)
        continue;

    // document is unpublish and user cannot edit document or document is trashed
    if ($access->docid && $item->document->published == JOOMDOC_STATE_UNPUBLISHED && !$access->canAnyEditOp)
        continue;

    if ($config->showFileicon)
    	$class = JoomDOCHelper::getFileIconClass($access->isFile ? $access->relativePath : 'folder');
    
    // url to open item detail
    $viewDocuments = JRoute::_(JoomDOCRoute::viewDocuments($access->relativePath, $access->alias));

    echo '<div class="document' . ($access->isFavorite ? ' favorite' : '') . '" style="padding:15px;">';
    echo '<h2 ' . ($class ? 'class="icon ' . $class . '"' : '') . '>';
    if ($access->canOpenFile || $access->canOpenFolder) {
        // link to open file/subfolder
	if($access->isFolder){
        	echo '<a href="' . $viewDocuments . '" title="">';
	}else{
		echo '<a class="download" href="' . JRoute::_(JoomDOCRoute::download($access->relativePath, $access->alias)) . '" title="">';
	}
 }
    // as item title use document title or file name. use title only if published. (that means that owner will see it even if unpublished)
    echo ($access->docid AND $item->document->published==JOOMDOC_STATE_PUBLISHED) ? $item->document->title : $item->getFileName();
    if ($access->canOpenFile || $access->canOpenFolder) {
        echo '</a>';
    }
    echo '</h2>';

    if ($access->canViewFileInfo && (($access->docid && $this->access->canShowFileDates) || (!$access->isFolder && $this->access->canShowFileInfo) || $access->isFavorite)) {
        echo '<div class="info">';
        if ($access->isFavorite) {
            echo '<span class="favorite">' . JText::_('JOOMDOC_FAVORITE') . '</span>';
        }
        if ($config->showFilesize && !$access->isFolder) {
            echo '<span class="filesize">' . JText::sprintf('JOOMDOC_FILESIZE', JoomDOCFileSystem::getFileSize($access->absolutePath)) . '</span>';
        }
        if ($access->docid) {
            if ($config->showCreated) {
                echo '<span class="created">' . JText::sprintf('JOOMDOC_CREATED', JHtml::date($item->document->created, JText::_('JOOMDOC_UPLOADED_DATE_' . JTAG))) . '</span>';
            }
            if ($config->showModified && JoomDOCHelper::canViewModified($item->document->created, $item->document->modified)) {
                echo '<span class="modified">' . JText::sprintf('JOOMDOC_MODIFIED', JHtml::date($item->document->modified, JText::_('JOOMDOC_UPLOADED_DATE_' . JTAG))) . '</span>';

            }
        }
        if ($config->showHits && !$access->isFolder) {
            echo '<span class="hits">' . JText::sprintf('JOOMDOC_HITS_INFO', JoomDOCHelper::number($item->hits)) . '</span>';
        }
        echo '<div class="clr"></div>';
        echo '</div>';
    }
    if ($access->docid && ($description = JString::trim($item->document->description)) && ($this->access->canShowAllDesc || ($access->isFolder && $config->showFolderDesc) || ($access->isFile && $config->showFileDesc))) {
        echo '<p>' . JoomDOCString::crop($description, 200) . '</p>';
    }

    if ($access->licenseID && $access->isFile) {
        echo '<a class="modal license" rel="{handler: \'iframe\', size: {x: 800, y: 600}, onClose: function() {}}" href="' . JoomDOCRoute::viewLicense($access->licenseID, $access->licenseAlias) . '">' . JText::sprintf('JOOMDOC_ITEM_LICENSE', $access->licenseTitle) . '</a>';
    }

    if ($access->canOpenFolder || $access->canOpenFile || $access->canDeleteDoc || $access->canEdit || $access->canCreate || $access->canDeleteFile || $access->canDownload) {
        echo '<div class="toolbar">';
        if ($config->showOpenFolder && $access->isFolder) {
            echo '<a class="open" href="' . $viewDocuments . '" title="">' . JText::_('JOOMDOC_DISPLAY_FOLDER') . '</a>';
        }
        if ($config->showOpenFile && $access->isFile) {
            //echo '<a class="open" href="' . $viewDocuments . '" title="">' . JText::_('JOOMDOC_DISPLAY_FILE') . '</a>';
        }
        if ($access->canDownload) {
            if ($access->licenseID) {
                echo '<a class="modal download" rel="{handler: \'iframe\', size: {x: ' . JOOMDOC_LIGHTBOX_WIDTH . ', y: ' . JOOMDOC_LIGHTBOX_HEIGHT . '}, onClose: function() {}}" href="' . JoomDOCRoute::viewLicense($access->licenseID, $access->licenseAlias, $access->relativePath, $access->alias) . '">' . JText::_('JOOMDOC_DOWNLOAD_FILE') . '</a>';
            } else {
               // echo '<a class="download" href="' . JRoute::_(JoomDOCRoute::download($access->relativePath, $access->alias)) . '" title="">' . JText::_('JOOMDOC_DOWNLOAD_FILE') . '</a>';
            }
        }
        if ($access->canCreate) {
            echo '<a class="add" href="' . JRoute::_(JoomDOCRoute::add($access->relativePath, $access->alias)) . '" title="">' . JText::_('JOOMDOC_ADD_DOCUMENT') . '</a>';
        }
        if ($access->canEdit) {
            echo '<a class="edit" href="' . JRoute::_(JoomDOCRoute::edit($access->relativePath, $access->alias)) . '" title="">' . JText::_('JOOMDOC_EDIT_DOC') . '</a>';
        }
        if ($access->canEditState) {
            if ($item->document->state == JOOMDOC_STATE_UNPUBLISHED) {
                echo '<a class="publish" href="' . JRoute::_(JoomDOCRoute::publish($access->relativePath, $access->alias)) . '" title="">' . JText::_('JOOMDOC_PUBLISH') . '</a>';
            } elseif ($item->document->state == JOOMDOC_STATE_PUBLISHED) {
                echo '<a class="unpublish" href="' . JRoute::_(JoomDOCRoute::unpublish($access->relativePath, $access->alias)) . '" title="">' . JText::_('JOOMDOC_UNPUBLISH') . '</a>';
            }
        }
        if ($access->canDeleteFile) {
            echo '<a class="delete" href="javascript:void(0)" onclick="JoomDOC.confirm(\'' . addslashes(JRoute::_(JoomDOCRoute::deletefile($access->relativePath, $access->alias))) . '\')" title="">' . JText::_('JOOMDOC_DELETE_ITEM') . '</a>';
        }
        if ($access->canDeleteDoc) {
            echo '<a class="deleteDocument" href="javascript:void(0)" onclick="JoomDOC.confirm(\'' . addslashes(JRoute::_(JoomDOCRoute::delete($access->relativePath, $access->alias))) . '\')" title="">' . JText::_('JOOMDOC_DELETE_DOCUMENT') . '</a>';
        }
        echo '<div class="clr"></div>';
        echo '</div>';
    }
    echo '</div>';
}
echo '<div class="pagination">' . $this->pagination->getListFooter() . '</div>';
echo '</div>';
echo '<input type="hidden" name="task" value="" />';
if (isset($this->search)) {
    echo '<input type="hidden" name="joomdoc_search" id="joomdoc_search" value="' . $this->search->search . '" />';
}
echo '<input type="hidden" id="joomdocToken" name="' . JSession::getFormToken() . '" value="1" />';
echo '</form>';
JoomDOCHelper::jsArray('joomDOCFiles', $files);
JoomDOCHelper::jsArray('joomDOCFolders', $folders);
?>
