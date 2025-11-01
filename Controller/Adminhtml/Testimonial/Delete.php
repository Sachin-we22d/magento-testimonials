<?php
declare(strict_types=1);

namespace KiwiCommerce\Testimonials\Controller\Adminhtml\Testimonial;

use Magento\Backend\App\Action;
use Magento\Backend\App\Action\Context;
use KiwiCommerce\Testimonials\Api\TestimonialRepositoryInterface;

class Delete extends Action
{
    public const ADMIN_RESOURCE = 'KiwiCommerce_Testimonials::testimonial_delete';
    
     /**
      * @var TestimonialRepositoryInterface
      */
    protected $testimonialRepository;

    /**
     * Constructor
     *
     * @param Context $context
     * @param TestimonialRepositoryInterface $testimonialRepository
     */
    public function __construct(
        Context $context,
        TestimonialRepositoryInterface $testimonialRepository
    ) {
        $this->testimonialRepository = $testimonialRepository;
        parent::__construct($context);
    }
    
    /**
     * Delete testimonial action
     *
     * @return \Magento\Framework\Controller\ResultInterface
     */
    public function execute()
    {
        $resultRedirect = $this->resultRedirectFactory->create();
        $id = $this->getRequest()->getParam('id');

        if ($id) {
            try {
                $this->testimonialRepository->deleteById($id);
                $this->messageManager->addSuccessMessage(__('The testimonial has been deleted.'));
                return $resultRedirect->setPath('*/*/');
            } catch (\Exception $e) {
                $this->messageManager->addErrorMessage($e->getMessage());
                return $resultRedirect->setPath('*/*/edit', ['id' => $id]);
            }
        }
        $this->messageManager->addErrorMessage(__('We can\'t find a testimonial to delete.'));
        return $resultRedirect->setPath('*/*/');
    }
}
