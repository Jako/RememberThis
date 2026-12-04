<?php
/**
 * RememberThisAdd Snippet
 *
 * @package rememberthis
 * @subpackage snippet
 */

namespace TreehillStudio\RememberThis\Snippets;

class RememberThisAdd extends Snippet
{
    /**
     * Get default snippet properties.
     *
     * @return array
     */
    public function getDefaultProperties()
    {
        return [
            'addTpl' => $this->modx->getOption('rememberthis.addTpl'),
            'tplPath' => $this->modx->getOption('rememberthis.tplPath'),
            'addId' => (isset($this->modx->resource)) ? $this->modx->resource->get('id') : 0
        ];
    }

    /**
     * Execute the snippet and return the result.
     *
     * @return string
     * @throws /Exception
     */
    public function execute()
    {
        $addId = $this->getProperty('addId');
        // Resources have numeric ids, other classes can use a string as keyname
        $addId = $this->rememberthis->getOption('packagename') ? (string)$addId : (int)$addId;
        $this->properties['addId'] = htmlspecialchars((string)$addId, ENT_QUOTES);

        return $this->rememberthis->showButton($addId, $this->getProperties());
    }
}
