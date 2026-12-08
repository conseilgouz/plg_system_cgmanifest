<?php
/**
 * @package 	CG Manifest
 * @copyright 	(c) 2026 www.conseilgouz.com
 * @license		GNU/GPL, https://www.gnu.org/licenses/gpl-3.0.html
 *
 */

namespace Conseilgouz\Plugin\System\CGManifest\Extension;

defined('_JEXEC') or die('Restricted access');

use Joomla\CMS\Plugin\CMSPlugin;
use Joomla\CMS\Factory;
use Joomla\CMS\Session\Session;
use Joomla\CMS\Uri\Uri;
use Joomla\Filesystem\File;
use Joomla\Event\SubscriberInterface;

final class Cgmanifest extends CMSPlugin implements SubscriberInterface
{
    /**
     * Returns an array of events this subscriber will listen to.
     *
     * @return  array
     *
     * @since   5.0.0
     */
    public static function getSubscribedEvents(): array
    {
        return ['onAfterDispatch' => 'onAfterDispatch',
                'onAjaxCgmanifest' => 'onAjaxCgmanifest'
                ];
    }

    public function onAfterDispatch($event)
    {
        $app = Factory::getApplication();
        $doc = $app->getDocument();
        if ($app->isClient('administrator')) { // uniquement en front
            return;
        }
        $dir = "media/plg_system_cgmanifest/json/";
        $file = JPATH_ROOT.'/'.$dir.'manifest.json';
        if (!is_file($file)) {// file exists ?
            if (!$this->createManifest()) { // no file
                return;
            }
        }
        $href = $dir.'manifest.json';
        //Set array for further attributes
        $attribs = array();
        $doc->addHeadLink($href, 'manifest', 'rel', $attribs);

    }
    private function createManifest(): bool
    {
        $app = Factory::getApplication();

        $dirtxt = "media/plg_system_cgmanifest/txt/";
        $dirjson =  "media/plg_system_cgmanifest/json/";
        $filetxt = JPATH_ROOT.'/'.$dirtxt.'manifest.txt';
        $fileout = JPATH_ROOT.'/'.$dirjson.'manifest.json';
        $readBuffer = file($filetxt, FILE_IGNORE_NEW_LINES);

        $short      = $this->params->get('short', $app->get('sitename'));
        if (strlen($short) > 30) {
            $short = substr($short, 0, 30).'...';
        }
        $sitename      = $this->params->get('sitename', $app->get('sitename'));
        $description = $this->params->get('MetaDesc', $app->get('MetaDesc'));
        $scope = Uri::root();
        $start = $this->params->get('starturl', '/');
        if ($start == '/') {
            $start = $scope;
        } else {
            $start = trim($start, '/');
            $start = $scope.$start;
        }
        $display = $this->params->get('display', 'minimal-ui');
        $image = $this->params->get('image192', 'media/plg_system_cgmanifest/images/joomla-192.png');
        $explode = explode('#', $image);
        $image192 = Uri::root().$explode[0];
        $image = $this->params->get('image340', 'media/plg_system_cgmanifest/images/joomla-340.png');
        $explode = explode('#', $image);
        $image340 = $explode[0] ? Uri::root().$explode[0] : $image192;
        $bgcolor = $this->params->get('bgcolor', 'lightgrey');
        $thcolor = $this->params->get('thcolor', 'lightblue');
        $out = "";
        foreach ($readBuffer as $id => $line) {
            if (strpos($line, '??short??') !== false) {
                $line = str_replace('??short??', $short, $line);
            }
            if (strpos($line, '??name??') !== false) {
                $line = str_replace('??name??', $sitename, $line);
            }
            if (strpos($line, '??description??') !== false) {
                $line = str_replace('??description??', $description, $line);
            }
            if (strpos($line, '??icon192??') !== false) {
                $line = str_replace('??icon192??', $image192, $line);
            }
            if (strpos($line, '??icon340??') !== false) {
                $line = str_replace('??icon340??', $image340, $line);
            }
            if (strpos($line, '??scope??') !== false) {
                $line = str_replace('??scope??', $scope, $line);
            }
            if (strpos($line, '??start??') !== false) {
                $line = str_replace('??start??', $start, $line);
            }
            if (strpos($line, '??display??') !== false) {
                $line = str_replace('??display??', $display, $line);
            }
            if (strpos($line, '??bgcolor??') !== false) {
                $line = str_replace('??bgcolor??', $bgcolor, $line);
            }
            if (strpos($line, '??thcolor??') !== false) {
                $line = str_replace('??thcolor??', $thcolor, $line);
            }
            $out .= $line.PHP_EOL;
        }
        $bool = File::write($fileout, $out);

        return true;
    }
    public function onAjaxCgmanifest()
    {
        if (!Session::checkToken()) {
            echo 'token error';
            return;
        }
        $user = Factory::getApplication()->getIdentity();
        if (!$user->authorise('core.edit', 'com_plugins')) {
            echo 'not authorized';
            return;
        }
        $input	= Factory::getApplication()->getInput();
        $task = $input->getString('task');
        if ($task != 'recreate') {
            echo 'not recreate';
            return;
        }
        $dir = "media/plg_system_cgmanifest/json/";
        $file = JPATH_ROOT.'/'.$dir.'manifest.json';
        if (is_file($file)) {
            File::delete($file);
        }
        $data = $input->getRaw('data');
        $params = [];
        $arr = explode(',', $data);
        foreach ($arr as $one) {
            $element = explode('=', $one);
            $this->params->set($element[0], urldecode($element[1]));
        }
        $this->createManifest();
        echo 'ok';
    }

}
