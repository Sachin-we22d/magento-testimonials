<?php
declare(strict_types=1);

namespace KiwiCommerce\Testimonials\Block\Testimonial;

use Magento\Framework\View\Element\Template;
use Magento\Framework\View\Element\Template\Context;
use KiwiCommerce\Testimonials\Model\ResourceModel\Testimonial\Collection;
use KiwiCommerce\Testimonials\Model\ResourceModel\Testimonial\CollectionFactory;

class ListTestimonial extends Template
{
    /**
     * @var CollectionFactory
     */
    private $collectionFactory;

    /**
     * @var string
     */
    private $mediaBaseUrl;

    /**
     * @param Context $context
     * @param CollectionFactory $collectionFactory
     * @param array $data
     */
    public function __construct(
        Context $context,
        CollectionFactory $collectionFactory,
        array $data = []
    ) {
        parent::__construct($context, $data);
        $this->collectionFactory = $collectionFactory;
        $this->mediaBaseUrl = $context->getStoreManager()->getStore()->getBaseUrl('media');
    }

    /**
     * Get testimonials collection
     *
     * @return Collection
     */
    public function getTestimonials(): Collection
    {
        $collection = $this->collectionFactory->create();
        $collection->addFieldToFilter('status', 1)
            ->setOrder('created_at', 'DESC');
        
        return $collection;
    }

    /**
     * Get testimonial image URL
     *
     * @param string $imagePath
     * @return string
     */
    public function getTestimonialImageUrl(string $imagePath): string
    {
        return $this->mediaBaseUrl . 'testimonials/' . $imagePath;
    }

    /**
     * Get default avatar URL
     *
     * @return string
     */
    public function getDefaultAvatarUrl(): string
    {
        return $this->getViewFileUrl('KiwiCommerce_Testimonials::images/default-avatar.png');
    }
}