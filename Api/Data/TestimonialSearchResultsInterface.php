<?php
declare(strict_types=1);

namespace KiwiCommerce\Testimonials\Api\Data;

use Magento\Framework\Api\SearchResultsInterface;

interface TestimonialSearchResultsInterface extends SearchResultsInterface
{
    /**
     * Get testimonial list
     *
     * @return \KiwiCommerce\Testimonials\Api\Data\TestimonialInterface[]
     */
    public function getItems();

    /**
     * Set testimonial list
     *
     * @param \KiwiCommerce\Testimonials\Api\Data\TestimonialInterface[] $items
     * @return $this
     */
    public function setItems(array $items);
}
