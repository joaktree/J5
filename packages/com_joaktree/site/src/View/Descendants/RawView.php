<?php
/**
 * Joomla! component Joaktree
 *
 * @version	2.0.0
 * @author	Niels van Dantzig (2009-2014) - Robert Gastaud (2017-2024)
 * @package	Joomla
 * @subpackage	Joaktree
 * @license	GNU/GPL
 *
 * Component for genealogy in Joomla!
 *
 * Joomla! 5.x conversion by Conseilgouz
 *
 */

namespace Joaktree\Component\Joaktree\Site\View\Descendants;

// no direct access
defined('_JEXEC') or die('Restricted access');

use Joomla\CMS\Factory;
use Joomla\CMS\Language\Text;
use Joomla\CMS\MVC\View\HtmlView;
use Joomla\CMS\Response\JsonResponse;
use Joomla\CMS\Session\Session;
use Joaktree\Component\Joaktree\Site\Helper\JoaktreeHelper;

/**
 * HTML View class for the Joaktree component
 */
class RawView extends HtmlView
{
    public function display($tpl = null)
    {
        if (!Session::checkToken('get')) {
            echo new JsonResponse(null, Text::_('JINVALID_TOKEN'), true);
            exit;
        }

        $lang 	= Factory::getApplication()->getLanguage();
        $lang->load('com_joaktree.gedcom', JPATH_ADMINISTRATOR);

        $model = $this->getModel();

        $params					= JoaktreeHelper::getJTParams();

        // Access
        $lists['userAccess'] 	= $model->getAccess();
        $lists['treeId'] 		= $model->getTreeId();
        $lists['technology'] 	= $model->getTechnology();

        // Person + generations
        $personId	 			= array();
        $this->person			= $model->getPerson();

        $personId[]		 		= $this->person->id.'|1';

        $lists[ 'startGenNum' ]	= 1;
        $lists[ 'endGenNum' ]	= (int) $params->get('descendantlevel', 20);
        $lists[ 'app_id' ]		= $this->person->app_id;

        $session = Factory::getApplication()->getSession();
        if ($lists['treeId'] != $session->get('joaktree.treeId') ||
            $lists['app_id'] != $session->get('joaktree.appId')) { // forgery ?
            echo Text::_('JT_NOACCESS');
            return false;
        }
        if (!$lists['userAccess']) {
            echo Text::_('JT_NOACCESS');
            return false;
        }

        $this->personId = $personId;
        $this->lists = $lists;
        parent::display($tpl);
    }


}
