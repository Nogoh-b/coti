<?php

namespace app\modules\v2\modules\account\models;

use Yii;
use yii\base\Model;
use yii\base\Exception;

/**
 * ContactForm is the model behind the contact form.
 */
class ContactForm extends Model
{
    public $name;
    public $email;
    public $subject;
    public $body;   
    public $attachPaths = [];


    /**
     * @return array the validation rules.
     */
    public function rules()
    {
        return [
            // name, email, subject and body are required
            [['name', 'email', 'subject', 'body'], 'required'],
            ['body', 'default', 'value' => '...'],
            // email has to be a valid email address
            ['email', 'email'],
        ];
    }

    /**
     * envoie un mail à un group d'adresse email.
     * @param array $email the target email address
     * @return bool whether the model passes validation
     */
    public function contactUsers( $users, $viewName = null, $params = [])
    {
        
        if ($this->validate())
        {
            //Model validé avec succès.
            // Compose un mail pour chaque email contenu dans le paramètre $emails
            $params['body'] = $this->body;
            $messages = [];
            //compteur
            $i = 0; 
            foreach ($users as $user) {
                $messages[$i] = Yii::$app->mailer->compose($viewName, ['user' => $user]+$params)
                    ->setTo($user->email)
                    ->setFrom([$this->email => $this->name])
                    ->setSubject($this->subject)
                    ->setTextBody($this->body);

                // ajout des éventuelles pièces jointes
                if($this->attachPaths!=NULL)
                    foreach ($this->attachPaths as $path)
                    {
                        $messages[$i]->attah($path);
                    }
                $i ++;
            }//End Foreach ($emails as $email)
            
            //Send multiple messages.
            try{
                return Yii::$app->mailer->sendMultiple($messages);
            } catch (Exception $ex) {

                return false;
            }
            

        }
        return false;
    }
    public function contactUsers1( $users, $viewName = null, $params = [],$datas=null)
    {
        
        if ($this->validate())
        {
            //Model validé avec succès.
            // Compose un mail pour chaque email contenu dans le paramètre $emails
            $params['body'] = $this->body;
            $messages = [];
            //compteur
            $i = 0; 
                $messages[$i] = Yii::$app->mailer->compose($viewName, ['user' => $users,'data'=>$datas]+$params)
                    ->setTo($users->email)
                    ->setFrom([$this->email => $this->name])
                    ->setSubject($this->subject)
                    ->setTextBody($this->body);

                // ajout des éventuelles pièces jointes
                if($this->attachPaths!=NULL)
                    foreach ($this->attachPaths as $path)
                    {
                        $messages[$i]->attah($path);
                    }
            //Send multiple messages.
            try{
                return Yii::$app->mailer->sendMultiple($messages);
            } catch (Exception $ex) {

                return false;
            }
            

        }
        return false;
    }

    public function sendOtp(){
        try {
            $email = Yii::$app->mailer->compose()
                ->setFrom('mail@mendofinances.cv') // Doit être vérifié dans SES
                ->setTo('nogohbrice@gmail.com') // Peut être n'importe quelle adresse si hors Sandbox
                ->setSubject('Test AWS SES')
                ->setTextBody('Ceci est un test');

            // Option : Forcer le nom d'affichage
            $email->getSwiftMessage()->getHeaders()->addTextHeader('From', 'Mendo Finances <mail@mendofinances.cv>');

            if ($email->send()) {
                echo "Email envoyé avec succès !";
            } else {
                throw new \Exception("Échec silencieux de l'envoi");
            }
            echo "Email envoyé avec succès !";
        } catch (\Exception $e) {
            Yii::error("Erreur d'envoi : " . $e->getMessage());
            // Enregistrez l'erreur dans un fichier
            file_put_contents(
                Yii::getAlias('@runtime/mail_errors.log'),
                date('Y-m-d H:i:s') . ' - ' . $e->getMessage() . "\n",
                FILE_APPEND
            );
        }
    }

    /**
     * Sends an email to the specified email address using the information collected by this model.
     * @param array $email the target email address
     * @return bool whether the model passes validation
     */
    public function contact(array $emails, $viewName = null, $params = [])
    {
        //
        if ($this->validate())
        {
            //Model validé avec succès.
            // Compose un mail pour chaque email contenu dans le paramètre $emails
            $params['body'] = $this->body;
            $messages = [];
            //compteur
            $i = 0; 
            foreach ($emails as $email) {
                $messages[$i] = Yii::$app->mailer->compose($viewName, $params)
                    ->setTo($email)
                    ->setFrom([$this->email => $this->name])
                    ->setSubject($this->subject)
                    ->setTextBody($this->body);

                // ajout des éventuelles pièces jointes
                foreach ($this->attachPaths as $path)
                {
                    $messages[$i]->attah($path);
                }
                $i ++;
            }//End Foreach ($emails as $email)
            
            //Send multiple messages.
            return Yii::$app->mailer->sendMultiple($messages);

        }
        
        
        return false;
    }
}
