<?php

declare(strict_types=1);

/*
 * (c) INSPIRED MINDS
 */

namespace InspiredMinds\ContaoPersonio\Controller\ContentElement;

use Contao\ContentModel;
use Contao\CoreBundle\Controller\ContentElement\AbstractContentElementController;
use Contao\CoreBundle\DependencyInjection\Attribute\AsContentElement;
use Contao\CoreBundle\Slug\Slug;
use Contao\CoreBundle\String\HtmlDecoder;
use Contao\PageModel;
use Contao\Template;
use InspiredMinds\ContaoPersonio\Controller\Page\PersonioJobPageController;
use InspiredMinds\ContaoPersonio\Model\Job;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;

#[AsContentElement(self::TYPE, template: 'ce_personio_job')]
class PersonioJobController extends AbstractContentElementController
{
    public const TYPE = 'personio_job';

    public function __construct(
        private readonly Slug $slug,
        private readonly HtmlDecoder $htmlDecoder,
    ) {
    }

    protected function getResponse(Template $template, ContentModel $model, Request $request): Response
    {
        if (!($job = $request->attributes->get('_content')) instanceof Job) {
            return new Response();
        }

        /** @var Job $job */
        $template->setData([...(array) $job, ...$template->getData()]);
        $template->set('job', $job);
        $template->set('date', $job->createdAt->format($this->getPageModel()->datimFormat));
        $template->set(
            'schemaOrg',
            array_filter([
                '@type' => 'JobPosting',
                'identifier' => '#/schema/job/'.$job->id,
                'title' => $this->htmlDecoder->inputEncodedToPlainText($job->name),
                'description' => $this->htmlDecoder->htmlToPlainText($job->jobDescriptionCombined ?? ''),
                'datePosted' => $job->createdAt->format('Y-m-d'),
                'employmentType' => array_filter([$job->schedule, $job->employmentType]),
                'hiringOrganization' => $job->subcompany ? [
                    '@type' => 'Organization',
                    'name' => $this->htmlDecoder->inputEncodedToPlainText($job->subcompany),
                ] : null,
                'jobLocation' => $job->office ? [
                    '@type' => 'Place',
                    'name' => $this->htmlDecoder->inputEncodedToPlainText($job->office),
                ] : null,
            ]),
        );

        if (($jumpTo = PageModel::findById($model->jumpTo)) && PersonioJobPageController::TYPE === $jumpTo->type) {
            $template->applyLink = $jumpTo->getFrontendUrl('/'.$this->slug->generate($job->name.' '.$job->id, $this->getPageModel()?->id ?? []));
        }

        return $template->getResponse();
    }
}
