<?php
declare(strict_types=1);

namespace KiwiCommerce\Testimonials\Controller\Adminhtml\Testimonial;

use Magento\Backend\App\Action;
use Magento\Backend\App\Action\Context;
use Magento\Ui\Component\MassAction\Filter;
use KiwiCommerce\Testimonials\Model\ResourceModel\Testimonial\CollectionFactory;
use KiwiCommerce\Testimonials\Api\TestimonialRepositoryInterface;

class MassDelete extends Action
{
    public const ADMIN_RESOURCE = 'KiwiCommerce_Testimonials::testimonial_delete';

    /**
     * @var Filter
     */
    protected $filter;

    /**
     * @var CollectionFactory
     */
    protected $collectionFactory;

    /**
     * @var TestimonialRepositoryInterface
     */
    protected $testimonialRepository;

    /**
     * 
     * @param \Magento\Backend\App\Action\Context $context
     * @param \Magento\Ui\Component\MassAction\Filter $filter
     * @param \KiwiCommerce\Testimonials\Model\ResourceModel\Testimonial\CollectionFactory $collectionFactory
     * @param \KiwiCommerce\Testimonials\Api\TestimonialRepositoryInterface $testimonialRepository
     */
    public function __construct(
        Context $context,
        Filter $filter,
        CollectionFactory $collectionFactory,
        TestimonialRepositoryInterface $testimonialRepository
    ) {
        $this->filter = $filter;
        $this->collectionFactory = $collectionFactory;
        $this->testimonialRepository = $testimonialRepository;
        parent::__construct($context);
    }

    /**
     * Mass delete action
     *
     * @return \Magento\Framework\Controller\ResultInterface
     */
    public function execute()
    {
        $collection = $this->filter->getCollection($this->collectionFactory->create());
        $collectionSize = $collection->getSize();

        foreach ($collection as $testimonial) {
            $this->testimonialRepository->delete($testimonial);
        }

        $this->messageManager->addSuccessMessage(__('A total of %1 record(s) have been deleted.', $collectionSize));
        $resultRedirect = $this->resultRedirectFactory->create();
        return $resultRedirect->setPath('*/*/');
    }
}
