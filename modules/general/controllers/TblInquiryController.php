<?php

namespace app\modules\general\controllers;

use Yii;
use app\modules\general\models\TblInquiry;
use app\modules\general\models\TblInquirySearch;
use yii\web\Controller;
use yii\web\NotFoundHttpException;
use yii\filters\VerbFilter;

/**
 * TblInquiryController implements the CRUD actions for TblInquiry model.
 */
class TblInquiryController extends \app\controllers\ChildController
{
  
    /**
     * Lists all TblInquiry models.
     * @return mixed
     */
    public function actionIndex()
    {
        $searchModel = new TblInquirySearch();
        $dataProvider = $searchModel->search(Yii::$app->request->queryParams);

        return $this->render('index', [
            'searchModel' => $searchModel,
            'dataProvider' => $dataProvider,
        ]);
    }

    /**
     * Finds the TblInquiry model based on its primary key value.
     * If the model is not found, a 404 HTTP exception will be thrown.
     * @param integer $id
     * @return TblInquiry the loaded model
     * @throws NotFoundHttpException if the model cannot be found
     */
    protected function findModel($id)
    {
        if (($model = TblInquiry::findOne($id)) !== null) {
            return $model;
        }

        throw new NotFoundHttpException(Yii::t('app', 'The requested page does not exist.'));
    }
}
