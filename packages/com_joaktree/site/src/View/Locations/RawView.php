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

namespace Joaktree\Component\Joaktree\Site\View\Locations;

// no direct access
defined('_JEXEC') or die('Restricted access');

use Joomla\CMS\Factory;
use Joomla\CMS\Language\Text;
use Joomla\CMS\MVC\View\HtmlView;
use Joomla\CMS\Session\Session;
use Joomla\CMS\Response\JsonResponse;
use Joaktree\Component\Joaktree\Site\Helper\JoaktreeHelper;

/**
 * HTML View class for the Joaktree component
 */
class RawView extends HtmlView
{
    public function display($tpl = null)
    {
        $lang 	= Factory::getApplication()->getLanguage();
        $lang->load('com_joaktree.gedcom', JPATH_ADMINISTRATOR);
        if (!Session::checkToken('get')) {
            echo new JsonResponse(null, Text::_('JINVALID_TOKEN'), true);
            exit;
        }
        $model = $this->getModel();

        $this->lists 		= array();

        // Load the parameters.
        $this->params 		= JoaktreeHelper::getJTParams();
        $services = $this->params->get('services');
        if (!is_object($services)) {
            $services = json_decode((string) $services);
        }
        $format = "raw";
        if (is_object($services) && ($services->interactivemap ?? '') == "Openstreetmap") {
            $format = "html";
        }
        // Get data from the model
        $this->treeinfo		= $model->getTreeinfo();
        $menus  			= $model->getMenus();

        // Id's and settings
        $this->lists['tree_id']		= $model->getTreeId();
        $this->lists['userAccess'] 	= $model->getAccess();
        $this->lists['menuItemId'] 	= $menus[ $this->lists['tree_id'] ];
        $this->lists['interactiveMap'] 	= $model->getInteractiveMap();

        $session = Factory::getApplication()->getSession();
        if ($this->lists['tree_id'] != $session->get('joaktree.treeId')) { // forgery ?
            echo Text::_('JT_NOACCESS');
            return false;
        }
        if (!$this->lists['userAccess']) {
            echo Text::_('JT_NOACCESS');
            return false;
        }

        //location list
        $this->lists['columns']		= (int) $this->params->get('columnsLoc', '3');
        $this->locationlist  		= $model->getLocationlist();
        $this->lists['numberRows']	= (int) ceil(count($this->locationlist) /  $this->lists['columns']);

        $this->lists['linkMap'] 	= 'index.php?option=com_joaktree'
                                        .'&view=interactivemap'
                                        .'&tmpl=component'
                                        .'&format='.$format
                                        .'&treeId='.$this->lists['tree_id'];
        $this->lists['linkList'] 	=  'index.php?option=com_joaktree'
                                        .'&view=list'
                                        .'&tmpl=component'
                                        .'&layout=location'
                                        .'&treeId='.$this->lists['tree_id'];
        parent::display($tpl);
    }
}
