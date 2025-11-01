<?php
declare(strict_types=1);

namespace KiwiCommerce\Testimonials\Model\ResourceModel\Testimonial;

use Magento\Framework\Model\ResourceModel\Db\Collection\AbstractCollection;

class Collection extends AbstractCollection
{
    /**
     * Primary key field name
     *
     * @var string
     */
    protected $_idFieldName = 'entity_id';

    /**
     * Event prefix for collection events
     *
     * @var string
     */
    protected $_eventPrefix = 'kiwicommerce_testimonials_collection';

    /**
     * Event object name for observers
     *
     * @var string
     */
    protected $_eventObject = 'testimonial_collection';

    /**
     * Initialize collection model and resource model
     *
     * @return void
     */
    protected function _construct()
    {
        $this->_init(
            \KiwiCommerce\Testimonials\Model\Testimonial::class,
            \KiwiCommerce\Testimonials\Model\ResourceModel\Testimonial::class
        );
    }
}
