<?php
namespace App\Components\Sign\In;

use Nette\Application\UI\Form;
use Nette\Security\AuthenticationException;
use Nette\Security\User;
use App\Security\LoginRateLimiter;
use Nette\Http\Request;
use StdClass;

class FormFactory
{
    public function __construct(
        private User $user,
        private LoginRateLimiter $limiter,
        private Request $httpRequest,
    ) {}

    public function create(): Form
    {
        $form = new Form();

        // CSRF ochrana (token + timeout)
        $form->addProtection('Platnost formuláře vypršela, odešlete ho prosím znovu.');

        // Honeypot proti robotům (musí zůstat prázdné)
        $form->addText('website')
            ->setHtmlAttribute('autocomplete', 'off')
            ->setHtmlAttribute('aria-hidden', 'true')
            ->setHtmlAttribute('style', 'display:none; visibility:hidden; height:0;')
            ->setNullable();

        $form->addEmail('email', 'Váš e-mail:')->setRequired('Povinné pole.');
        $form->addPassword('password', 'Vaše heslo:')->setRequired('Povinné pole.');
        $form->addSubmit('send', 'Přihlásit se');

        $form->onSuccess[] = [$this, 'onSuccessSignIn'];
        return $form;
    }

    public function onSuccessSignIn(Form $form, StdClass $values): void
    {
        // Honeypot – když není prázdné, tváříme se, že vše ok, ale nic neuděláme
        if (!empty($values->website)) {
            $form->addError('Neplatný požadavek.');
            return;
        }

        $ip = $this->httpRequest->getRemoteAddress() ?? 'unknown';
        $identityKey = strtolower(trim((string) $values->email));

        // Rate-limit: zamknuto?
        if (!$this->limiter->canAttempt($ip, $identityKey)) {
            $retry = $this->limiter->getRetryAfterSeconds($ip, $identityKey);
            $form->addError('Příliš mnoho neúspěšných pokusů. Zkuste to znovu za ' . $retry . ' s.');
            return;
        }

        try {
            $this->user->login($values->email, $values->password);
            $this->limiter->recordSuccess($ip, $identityKey);
            // sem případně redirect po úspěchu
        } catch (AuthenticationException $e) {
            $this->limiter->recordFailure($ip, $identityKey);
            // Záměrně obecná hláška (neprozrazovat, co je špatně)
            $form->addError('Špatné přihlašovací údaje.');
        }
    }
}