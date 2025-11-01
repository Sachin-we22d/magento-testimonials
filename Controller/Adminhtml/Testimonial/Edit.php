<?php
declare(strict_types=1);

namespace KiwiCommerce\Testimonials\Controller\Adminhtml\Testimonial;

use Magento\Backend\App\Action;
use Magento\Backend\App\Action\Context;
use Magento\Framework\View\Result\PageFactory;
use Magento\Framework\Registry;
use KiwiCommerce\Testimonials\Api\TestimonialRepositoryInterface;

class Edit extends Action
{
    public const ADMIN_RESOURCE = 'KiwiCommerce_Testimonials::testimonial_edit';

    /**
     * @var PageFactory
     */
    protected $resultPageFactory;

    /**
     * @var Registry
     */
    protected $coreRegistry;

    /**
     * @var TestimonialRepositoryInterface
     */
    protected $testimonialRepository;

    /**
     * Constructor
     *
     * @param Context $context
     * @param PageFactory $resultPageFactory
     * @param Registry $coreRegistry
     * @param TestimonialRepositoryInterface $testimonialRepository
     */
    public function __construct(
        Context $context,
        PageFactory $resultPageFactory,
        Registry $coreRegistry,
        TestimonialRepositoryInterface $testimonialRepository
    ) {
        $this->resultPageFactory = $resultPageFactory;
        $this->coreRegistry = $coreRegistry;
        $this->testimonialRepository = $testimonialRepository;
        parent::__construct($context);
    }

    /**
     * Edit testimonial action
     *
     * @return \Magento\Framework\Controller\ResultInterface
     */
    public function execute()
    {
        $id = $this->getRequest()->getParam('id');
        $model = null;

        if ($id) {
            try {
                $model = $this->testimonialRepository->getById($id);
            } catch (\Exception $e) {
                $this->messageManager->addErrorMessage(__('This testimonial no longer exists.'));
                $resultRedirect = $this->resultRedirectFactory->create();
                return $resultRedirect->setPath('*/*/');
            }
        }

        $this->coreRegistry->register('kiwicommerce_testimonials', $model);
        $resultPage = $this->resultPageFactory->create();
        $resultPage->setActiveMenu('KiwiCommerce_Testimonials::testimonial_manage');
        $resultPage->getConfig()->getTitle()->prepend(
            $id ? __('Edit Testimonial') : __('New Testimonial')
        );

        return $resultPage;
    }
}
