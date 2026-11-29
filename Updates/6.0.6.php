<?php

/**
 * Matomo - free/libre analytics platform
 *
 * @link    https://matomo.org
 * @license https://www.gnu.org/licenses/gpl-3.0.html GPL v3 or later
 */

namespace Piwik\Plugins\EcommerceEnhanced;

use Piwik\Plugins\EcommerceEnhanced\Dao\Schema;
use Piwik\Updater;
use Piwik\Updates as PiwikUpdates;

/**
 * Creates the Ecommerce Enhanced log tables an instance may lack: the plugin only created them on install,
 * so an instance where the install did not create them all (database restored without them, plugin installed
 * by copying files, development build older than the tables) failed on the visits log and the reports.
 * Tables that already exist are left as they are.
 */
class Updates_6_0_6 extends PiwikUpdates
{
    public function doUpdate(Updater $updater)
    {
        (new Schema())->install();
    }
}
