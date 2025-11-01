<?php
declare(strict_types=1);

namespace KiwiCommerce\Testimonials\Console\Command;

use KiwiCommerce\Testimonials\Model\TestimonialFactory;
use KiwiCommerce\Testimonials\Api\TestimonialRepositoryInterface;
use Symfony\Component\Console\Command\Command;
use Symfony\Component\Console\Input\InputArgument;
use Symfony\Component\Console\Input\InputInterface;
use Symfony\Component\Console\Output\OutputInterface;
use Magento\Framework\File\Csv;

class ImportTestimonial extends Command
{
    protected const CSV_FILE = 'csv_file';

    /**
     * @var TestimonialFactory
     */
    protected $testimonialFactory;

    /**
     * @var TestimonialRepositoryInterface
     */
    protected $testimonialRepository;

    /**
     * @var Csv
     */
    protected $csv;

    /**
     * Constructor
     *
     * @param TestimonialFactory $testimonialFactory
     * @param TestimonialRepositoryInterface $testimonialRepository
     * @param Csv $csv
     */
    public function __construct(
        TestimonialFactory $testimonialFactory,
        TestimonialRepositoryInterface $testimonialRepository,
        Csv $csv
    ) {
        parent::__construct();
        $this->testimonialFactory = $testimonialFactory;
        $this->testimonialRepository = $testimonialRepository;
        $this->csv = $csv;
    }

    /**
     * Configure command
     */
    protected function configure()
    {
        $this->setName('kiwicommerce:testimonial:import')
            ->setDescription('Import testimonials from CSV file')
            ->addArgument(
                self::CSV_FILE,
                InputArgument::REQUIRED,
                'CSV file path'
            );
        parent::configure();
    }

    /**
     * Execute command
     *
     * @param InputInterface $input
     * @param OutputInterface $output
     * @return int
     */
    protected function execute(InputInterface $input, OutputInterface $output)
    {
        $csvFile = $input->getArgument(self::CSV_FILE);

        if (!file_exists($csvFile)) {
            $output->writeln('<error>File not found: ' . $csvFile . '</error>');
            return \Magento\Framework\Console\Cli::RETURN_FAILURE;
        }

        try {
            $csvData = $this->csv->getData($csvFile);
            $headers = array_shift($csvData);
            $imported = 0;

            foreach ($csvData as $row) {
                $data = array_combine($headers, $row);
                $testimonial = $this->testimonialFactory->create();
                $testimonial->setData($data);
                $this->testimonialRepository->save($testimonial);
                $imported++;
            }

            $output->writeln('<info>Successfully imported ' . $imported . ' testimonials.</info>');
            return \Magento\Framework\Console\Cli::RETURN_SUCCESS;
        } catch (\Exception $e) {
            $output->writeln('<error>' . $e->getMessage() . '</error>');
            return \Magento\Framework\Console\Cli::RETURN_FAILURE;
        }
    }
}
