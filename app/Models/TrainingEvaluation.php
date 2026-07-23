<?php

namespace App\Models;

use App\Models\Training\Training;
use App\Models\TrainingProvider;
use Illuminate\Database\Eloquent\Model;

class TrainingEvaluation extends Model
{
    protected $table = 'training_evaluations';

    // NOTE: 'training_provider_id' removed — that column does not exist
    // on the training_evaluations table (confirmed via
    // Schema::getColumnListing('training_evaluations')). Mass-assigning
    // it will always throw a "Column not found" QueryException.
    protected $fillable = [
        'training_id',
        'training_report_id',
        'evaluation_date',
        'training_location',
        'trainer_name',
        'evaluator_name',
        'q1_objective_clarity',    'q1_comment',
        'q2_topic_relevance',      'q2_comment',
        'q3_content_organization', 'q3_comment',
        'q4_usefulness',           'q4_comment',
        'q5_trainer_knowledge',    'q5_comment',
        'q6_trainer_preparation',  'q6_comment',
        'q7_time_sufficiency',     'q7_comment',
        'q8_room_comfort',         'q8_comment',
        'q9_recommendation',       'q9_comment',
        'q10_implementation_pledge','q10_comment',
        'average_score',
    ];

    protected $casts = [
        'evaluation_date' => 'date',
        'average_score'   => 'decimal:2',
    ];

    public static array $questions = [
        'q1'  => 'The Objective of the Training was clearly defined',
        'q2'  => 'The topics covered were very relevant to me',
        'q3'  => 'The contents were organized and easy to follow',
        'q4'  => 'The training experience will be useful for my work',
        'q5'  => 'The trainer was very knowledgeable about the training topics',
        'q6'  => 'The trainer was very well prepared',
        'q7'  => 'The time allocated for the training was sufficient',
        'q8'  => 'The training room was well organized and comfortable',
        'q9'  => 'I will recommend such training for every staff of LMI',
        'q10' => 'I pledge to implement the knowledge gained from this training to improve my day to day work',
    ];

    // ── Relationships ──────────────────────────────────────────────────

    public function training()
    {
        return $this->belongsTo(Training::class);
    }

    // NOTE: this relationship references a training_provider_id foreign
    // key that doesn't exist on this table. Left in place for now since
    // nothing calls it, but it will throw if ever used. Remove or add
    // the column via migration if you need this relationship later.
    public function trainingProvider()
    {
        return $this->belongsTo(TrainingProvider::class);
    }

    public function trainingReport()
    {
        return $this->belongsTo(TrainingReport::class);
    }

    // ── Helpers ────────────────────────────────────────────────────────

    public static function computeAverage(array $data): float
    {
        $fields = [
            'q1_objective_clarity',
            'q2_topic_relevance',
            'q3_content_organization',
            'q4_usefulness',
            'q5_trainer_knowledge',
            'q6_trainer_preparation',
            'q7_time_sufficiency',
            'q8_room_comfort',
            'q9_recommendation',
            'q10_implementation_pledge',
        ];

        $values = array_filter(
            array_map(fn($f) => isset($data[$f]) ? (float) $data[$f] : null, $fields),
            fn($v) => $v !== null
        );

        return count($values) > 0 ? round(array_sum($values) / count($values), 2) : 0;
    }

    private static function scoreField(string $key): string
    {
        $map = [
            'q1'  => 'objective_clarity',
            'q2'  => 'topic_relevance',
            'q3'  => 'content_organization',
            'q4'  => 'usefulness',
            'q5'  => 'trainer_knowledge',
            'q6'  => 'trainer_preparation',
            'q7'  => 'time_sufficiency',
            'q8'  => 'room_comfort',
            'q9'  => 'recommendation',
            'q10' => 'implementation_pledge',
        ];

        return $map[$key] ?? '';
    }
}