<?php

namespace app\models;

use Yii;

/**
 * This is the model class for table "profiles".
 *
 * @property int $id
 * @property int $user_id
 * @property string $gender
 * @property string $city
 *
 * @property Users $user
 * @property Users $user0
 */
class Profiles extends \yii\db\ActiveRecord
{

    /**
     * ENUM field values
     */
    const GENDER_M = 'M';
    const GENDER_F = 'F';

    /**
     * {@inheritdoc}
     */
    public static function tableName()
    {
        return 'profiles';
    }

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['user_id', 'gender', 'city'], 'required'],
            [['user_id'], 'integer'],
            [['gender'], 'string'],
            [['city'], 'string', 'max' => 255],
            ['gender', 'in', 'range' => array_keys(self::optsGender())],
            [['user_id'], 'exist', 'skipOnError' => true, 'targetClass' => Users::class, 'targetAttribute' => ['user_id' => 'id']],
            [['user_id'], 'exist', 'skipOnError' => true, 'targetClass' => Users::class, 'targetAttribute' => ['user_id' => 'id']],
        ];
    }

    /**
     * {@inheritdoc}
     */
    public function attributeLabels()
    {
        return [
            'id' => 'ID',
            'user_id' => 'User ID',
            'gender' => 'Gender',
            'city' => 'City',
        ];
    }

    /**
     * Gets query for [[User]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getUser()
    {
        return $this->hasOne(Users::class, ['id' => 'user_id']);
    }

    /**
     * Gets query for [[User0]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getUser0()
    {
        return $this->hasOne(Users::class, ['id' => 'user_id']);
    }


    /**
     * column gender ENUM value labels
     * @return string[]
     */
    public static function optsGender()
    {
        return [
            self::GENDER_M => 'M',
            self::GENDER_F => 'F',
        ];
    }

    /**
     * @return string
     */
    public function displayGender()
    {
        return self::optsGender()[$this->gender];
    }

    /**
     * @return bool
     */
    public function isGenderM()
    {
        return $this->gender === self::GENDER_M;
    }

    public function setGenderToM()
    {
        $this->gender = self::GENDER_M;
    }

    /**
     * @return bool
     */
    public function isGenderF()
    {
        return $this->gender === self::GENDER_F;
    }

    public function setGenderToF()
    {
        $this->gender = self::GENDER_F;
    }
}
