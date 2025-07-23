<?php

namespace Severyak\LearningGuestbook\Facades;

use Severyak\LearningGuestbook\Dtos\MessageDto;
use Severyak\LearningGuestbook\Interfaces\MessageBuilderInterface;
use Severyak\LearningGuestbook\Interfaces\MessageListViewModelFacadeInterface;
use Severyak\LearningGuestbook\Interfaces\MessageListViewModelFactoryInterface;
use Severyak\LearningGuestbook\Interfaces\MessageRepositoryInterface;
use Severyak\LearningGuestbook\ViewModels\MessageListViewModel;

class MessageListViewModelFacade implements MessageListViewModelFacadeInterface
{
    public function __construct(
        private MessageRepositoryInterface $messageRepository,
        private MessageBuilderInterface $messageBuilder,
        private MessageListViewModelFactoryInterface $messageListViewModelFactory,
    ) {
    }

    public function build(): MessageListViewModel
    {
        $messageEntities = $this->messageRepository->findAll();

        /** @var MessageDto[] $messageDtos */
        $messageDtos = [];
        foreach ($messageEntities as $messageEntity) {
            $messageDtos[] = $this->messageBuilder->build($messageEntity);
        }

        return $this->messageListViewModelFactory->create($messageDtos, -1, count($messageDtos));
    }
}
