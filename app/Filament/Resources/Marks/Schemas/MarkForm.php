<?php

namespace App\Filament\Resources\Marks\Schemas;

use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Schema;
use App\Models\student;
use App\Models\GradeSubject;
use App\Models\SubjectFullMark;
use Closure;

class MarkForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Select::make('student_id')
                    ->label('الطالب')
                    ->relationship('student', 'full_name')
                    ->required()
                    ->searchable()
                    ->preload()
                    ->live()
                    ->default(fn () => session('last_mark_data.student_id'))
                    ->afterStateUpdated(fn ($state, callable $set) => $set('subject_id', null)),
                    
                Select::make('subject_id')
                    ->label('المادة')
                    ->options(function (callable $get) {
                        $studentId = $get('student_id');
                        if (!$studentId) {
                            return [];
                        }
                        
                        $student = student::find($studentId);
                        if (!$student || !$student->grade_id) {
                            return [];
                        }
                        
                        // جلب المواد المرتبطة بالصف الدراسي للطالب
                        $gradeSubjects = GradeSubject::where('gradeID', $student->grade_id)
                            ->with('subject')
                            ->get();
                        
                        return $gradeSubjects->pluck('subject.name', 'subject.id');
                    })
                    ->required()
                    ->searchable()
                    ->preload()
                    ->default(fn () => session('last_mark_data.subject_id'))
                    ->disabled(fn (callable $get) => !$get('student_id'))
                    ->helperText('اختر الطالب أولاً لعرض المواد المتوافقة مع صفه الدراسي'),
                    
                Select::make('AcademicPeriodID')
                    ->label('الفترة الدراسية')
                    ->relationship('academicPeriod', 'PeriodName')
                    ->required()
                    ->preload()
                    ->default(fn () => session('last_mark_data.AcademicPeriodID'))
                    ->native(false),
                    
                Select::make('academic_year_id')
                    ->label('السنة الدراسية')
                    ->relationship('academicYear', 'year_label')
                    ->required()
                    ->default(fn () => session('last_mark_data.academic_year_id'))
                    ->preload(),
                    
                TextInput::make('student_mark')
                    ->label('درجة الطالب')
                    ->required()
                    ->numeric()
                    ->minValue(0)
                    ->helperText('سيتم التحقق من الدرجة بناءً على الدرجة الكاملة للمادة')
                    ->rule(function (callable $get) {
                        return function (string $attribute, $value, Closure $fail) use ($get) {
                            if ($value === null || $value === '') {
                                return;
                            }

                            $studentId = $get('student_id');
                            $subjectId = $get('subject_id');
                            $periodId = $get('AcademicPeriodID');

                            if (! $studentId || ! $subjectId) {
                                return;
                            }

                            $student = student::find($studentId);
                            $gradeId = $student?->grade_id;

                            if (! $gradeId) {
                                return;
                            }

                            $fullMarkQuery = SubjectFullMark::query()
                                ->where('subjectId', $subjectId)
                                ->where('gradeID', $gradeId);

                            if ($periodId) {
                                $fullMarkQuery->where('academicperiodID', $periodId);
                            }

                            $fullMark = $fullMarkQuery->value('FullMark');

                            if ($fullMark === null) {
                                return;
                            }

                            if ((float) $value > (float) $fullMark) {
                                $fail('الدرجة المدخلة تتجاوز الدرجة الكاملة للمادة (' . $fullMark . ').');
                            }
                        };
                    }),
            ]);
    }
}

