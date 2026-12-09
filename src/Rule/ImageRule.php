<?php
/**
* CG Manifest  - Joomla 5.x/6.x Plugin
* @license https://www.gnu.org/licenses/gpl-3.0.html GNU/GPL
* @copyright (c) 2026 ConseilGouz. All Rights Reserved.
* @author ConseilGouz
**/

namespace Conseilgouz\Plugin\System\CGManifest\Rule;

defined('_JEXEC') or die('Restricted access');
use Joomla\CMS\Factory;
use Joomla\CMS\Form\Form;
use Joomla\CMS\Form\FormRule;
use Joomla\CMS\Language\Text;
use Joomla\Registry\Registry;

class ImageRule extends FormRule
{
    public function test(\SimpleXMLElement $element, $value, $group = null, ?Registry $input = null, ?Form $form = null)
    {

        if (!empty($value)) {

            $imgPath = JPATH_ROOT . '/' . $value;
            $imgInfo = pathinfo($imgPath);
            if (!isset($imgInfo['extension']) || !$imgInfo['extension']) {
                Factory::getApplication()->enqueueMessage(Text::_('PLG_SYSTEM_CGMANIFEST_NOEXTENSION'), 'error');
                return false;
            }
            $infos = explode('?', $imgInfo['extension']);
            if (!in_array(strtolower($infos[0]), ['png','webp'])) {
                Factory::getApplication()->enqueueMessage(Text::sprintf('PLG_SYSTEM_CGMANIFEST_WRONGEXTENSION', $infos[0]), 'error');
                return false;
            }
            $sizes = explode('&', $infos[1]);
            $width = trim($sizes[0], "width=");
            $height = trim($sizes[1], "height=");
            if ($height < 144 || $width < 144) {
                Factory::getApplication()->enqueueMessage(Text::sprintf('PLG_SYSTEM_CGMANIFEST_TOOSMALL', $width, $height), 'error');
                return false;
            }
        }
        return true;

    }
}
