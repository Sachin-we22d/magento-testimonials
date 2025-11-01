<?php
namespace KiwiCommerce\Testimonials\Controller\Adminhtml\Testimonial;

use Magento\Backend\App\Action;
use Magento\Backend\App\Action\Context;
use Magento\Framework\App\Response\Http\FileFactory;
use Magento\Framework\App\Filesystem\DirectoryList;
use KiwiCommerce\Testimonials\Model\ResourceModel\Testimonial\CollectionFactory;
use Magento\Framework\Convert\Excel;

class ExportXml extends Action
{
    const ADMIN_RESOURCE = 'KiwiCommerce_Testimonials::testimonial_list';

    protected $fileFactory;
    protected $collectionFactory;
    protected $excel;

    public function __construct(
        Context $context,
        FileFactory $fileFactory,
        CollectionFactory $collectionFactory,
        Excel $excel
    ) {
        $this->fileFactory = $fileFactory;
        $this->collectionFactory = $collectionFactory;
        $this->excel = $excel;
        parent::__construct($context);
    }

    public function execute()
    {
        $fileName = 'testimonials_' . date('Y-m-d_H-i-s') . '.xml';
        $collection = $this->collectionFactory->create();
        
        $content = [];
        $content[] = [
            __('ID'),
            __('Company Name'),
            __('Name'),
            __('Message'),
            __('Post'),
            __('Profile Picture'),
            __('Status'),
            __('Created At'),
            __('Updated At')
        ];

        foreach ($collection as $item) {
            $content[] = [
                $item->getId(),
                $item->getCompanyName(),
                $item->getName(),
                $item->getMessage(),
                $item->getPost(),
                $item->getProfilePic(),
                $item->getStatus() == 1 ? __('Enabled') : __('Disabled'),
                $item->getCreatedAt(),
                $item->getUpdatedAt()
            ];
        }

        $xmlContent = $this->excel->convert($content);

        return $this->fileFactory->create(
            $fileName,
            $xmlContent,
            DirectoryList::VAR_DIR
        );
    }
}
