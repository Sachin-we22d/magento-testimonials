<?php
declare(strict_types=1);

namespace KiwiCommerce\Testimonials\Model\ResourceModel;

use Magento\Framework\Model\ResourceModel\Db\AbstractDb;

class Testimonial extends AbstractDb
{
    /**
     * Initialize resource model
     *
     * @return void
     */
    protected function _construct()
    {
        $this->_init('kiwicommerce_testimonials', 'entity_id');
    }
}
